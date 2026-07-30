<?php

class AuthController extends Controller {
    public function index() {
        $this->redirect('/auth/login');
    }

    public function login() {
        session_start();
        if (isset($_SESSION['user'])) {
            $this->redirect('/dashboard');
        }

        $data['judul'] = 'Login - SIGAP';
        $this->view('templates/header', $data);
        $this->view('auth/login', $data);
        $this->view('templates/footer');
    }

    public function proses_login() {
        session_start();
        if ($_SERVER['REQUEST_METHOD'] == 'POST') {
            $username = $_POST['username'];
            $password = $_POST['password'];

            $user = $this->model('User')->getUserByUsername($username);

            if ($user && password_verify($password, $user['password'])) {
                $_SESSION['user'] = $user;
                $this->redirect('/dashboard');
            } else {
                $_SESSION['flash'] = 'Username atau Password salah!';
                $this->redirect('/auth/login');
            }
        }
    }

    public function register() {
        session_start();
        if (isset($_SESSION['user'])) {
            $this->redirect('/dashboard');
        }

        $data['judul'] = 'Register - SIGAP';
        $this->view('templates/header', $data);
        $this->view('auth/register', $data);
        $this->view('templates/footer');
    }

    public function proses_register() {
        session_start();
        if ($_SERVER['REQUEST_METHOD'] == 'POST') {
            if ($this->model('User')->registerUser($_POST) > 0) {
                $_SESSION['flash'] = 'Registrasi berhasil! Silakan login.';
                $this->redirect('/auth/login');
            } else {
                $_SESSION['flash'] = 'Registrasi gagal!';
                $this->redirect('/auth/register');
            }
        }
    }

    public function logout() {
        session_start();
        session_unset();
        session_destroy();
        $this->redirect('/auth/login');
    }
}
