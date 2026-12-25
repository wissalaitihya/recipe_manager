<?php

require_once __DIR__ . '/../includes/auth.php';
require_once __DIR__ . '/../models/admin.php';

class AdminController
{
    private $adminModel;

    public function __construct()
    {
        Auth::exigerAdmin();

        $this->adminModel = new Admin();
    }

    public function dashboard()
{
    $totalUsers = $this->adminModel->countUsers();
    $totalRecipes = $this->adminModel->countRecipes();
    $publicRecipes = $this->adminModel->countPublicRecipes();
    $privateRecipes = $this->adminModel->countPrivateRecipes();
    $totalCategories = $this->adminModel->countCategories();

    $users = $this->adminModel->getAllUsers();
    $allRecipes = $this->adminModel->getAllRecipes();

    require __DIR__ . '/../views/admin/dashboard.php';
}
}

$adminController = new AdminController();
$adminController->dashboard();