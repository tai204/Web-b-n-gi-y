<?php
class AdminController
{
    public function __construct()
    {
        if (!is_admin()) {
            header('Location: index.php?controller=home');
            exit;
        }
    }

    public function index()
    {
        require './view/admin/dashboard.php';
    }
}
