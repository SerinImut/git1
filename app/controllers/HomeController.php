<?php

class HomeController extends Controller {
    public function index() {
        session_start();
        if (isset($_SESSION['user'])) {
            $this->redirect('/dashboard');
        } else {
            $this->redirect('/auth/login');
        }
    }
}
