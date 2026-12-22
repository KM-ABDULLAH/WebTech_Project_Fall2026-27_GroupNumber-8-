<?php
class BusinessController
{
    public function index()
    {
        if (isset($_SESSION['user_email'])) {
            header('Location: index.php?page=dashboard');
            exit;
        }

        $rememberedEmail = $_COOKIE['remember_email'] ?? '';
        $loginError = $_SESSION['login_error'] ?? '';
        unset($_SESSION['login_error']);   // show the error only once

        require __DIR__ . '/../views/business.php';
    }
}
