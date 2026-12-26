<?php
require_once __DIR__ . '/../models/user.php';
require_once __DIR__ . '/../includes/csrf.php';

class AuthController
{
    public function login()
    {
        include __DIR__ . '/../views/auth/login.php';
    }

    public function register()
    {
        include __DIR__ . '/../views/auth/register.php';
    }

    public function handleLogin()
{
    if ($_SERVER['REQUEST_METHOD'] === 'POST') {
        $email = $_POST['email'] ?? '';
        $password = $_POST['password'] ?? '';

        $user = new User();
        $user->setEmail($email);
        $user->setPassword($password);

        if ($user->login()) {

            if (session_status() === PHP_SESSION_NONE) {
                session_start();
            }

            session_regenerate_id(true);

            $_SESSION['user_id'] = $user->getId();
            $_SESSION['user_name'] = $user->getUsername();
            $_SESSION['role'] = $user->getRole();

            if ($_SESSION['role'] === 'admin') {
                header("Location: /Recipe_M/controllers/adminController.php");
                exit();
            }

            header("Location: /Recipe_M/views/recipes/dashboard.php");
            exit();

        } else {
            header("Location: /Recipe_M/views/auth/login.php?error=Identifiants+incorrects");
            exit();
        }
    }
}
    

    public function handleRegister()
    {
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
        $email = $_POST['email'] ?? '';
        $password = $_POST['password'] ?? '';

        $user = new User();
        $user->setEmail($email);
        $user->setPassword($password);

        if ($user->login()) {

            if (session_status() === PHP_SESSION_NONE) {
                session_start();
            }

            session_regenerate_id(true);

            $_SESSION['user_id'] = $user->getId();
            $_SESSION['user_name'] = $user->getUsername();
            $_SESSION['role'] = $user->getRole();

            if ($_SESSION['role'] === 'admin') {
                header("Location: adminController.php");
            } else {
                header("Location: ../views/recipes/dashboard.php");
            }

            exit();

        } else {
            header("Location: ../views/auth/login.php?error=Identifiants+incorrects");
            exit();
        }
        }
    }

    public function handleLogout()
   {
      if ($_SERVER['REQUEST_METHOD'] === 'POST') {
        Csrf::verify();

        session_unset();
        session_destroy();

        header("Location: ../views/auth/login.php");
        exit();
    }

    http_response_code(405);
    }
}

// classic way handling
$authController = new AuthController();
if (isset($_GET['action'])) {
    $action = $_GET['action'];
    if ($action === 'login') {
        $authController->handleLogin();
    } elseif ($action === 'register') {
        $authController->handleRegister();
    } elseif ($action === 'logout') {
        $authController->handleLogout();
    }
}