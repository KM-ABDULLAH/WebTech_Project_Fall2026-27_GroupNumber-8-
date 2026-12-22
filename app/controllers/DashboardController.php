<?php
class DashboardController
{
    public function index()
    {
        if (!isset($_SESSION['user_email'])) {
            header('Location: index.php?page=business&mode=login');
            exit;
        }

        $userEmail = $_SESSION['user_email'];
        require __DIR__ . '/../views/dashboard.php';
    }
}
