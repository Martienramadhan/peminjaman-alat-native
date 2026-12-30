<?php

require_once 'app/models/UserModel.php';

class LoginController
{
    //Menampilkan halaman login
    public function index()
    {
        require_once 'app/views/login/login.php';
    }

    //Proses login
    public function login()
    {
        $model = new UserModel ();
        $user = $model->login($_POST['username'], $_POST['password']);

        if ($user) {
            $_SESSION['login'] = true;
            $_SESSION['username'] = $user['username'];

            header("Location: index.php?page=dashboard");
            exit;
        } else { 
            $pesan = "Username atau Password salah!";
            require_once 'app/views/login/login.php';
        }
    }

    //Logout
    public function logout()
    {
        session_destroy();
        header("Location:index.php?page=login");
        exit;
    }
}

?>