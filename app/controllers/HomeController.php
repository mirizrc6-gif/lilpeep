<?php
class HomeController
{
    public function __construct()
    {
        if (!isset($_SESSION['id_user'])) {
            header('location: ' . BASE_URL . '/login');
            exit;
        }
    }
    public function index(){
        $data = [
            'title' => 'Inicio - LIL PEEP',
            'first_name' => $_SESSION['first_name'],
            'last_name' => $_SESSION['last_name'] ?? '',
            'profile_photo' => $_SESSION['profile_photo'] ?? null
        ];

        require_once 'app/views/layouts/header.php';
        require_once 'app/views/home/home.php';
        require_once 'app/views/layouts/footer.php';
    }
}