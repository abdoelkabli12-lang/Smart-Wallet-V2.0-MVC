<?php

require_once __DIR__ . '/../models/User.php';
require_once __DIR__ . '/../Database/Database.php';

class AuthController
{
    private User $userModel;

    public function __construct()
    {
        $database = Database::getInstance();
        $db = $database->getConnection();

        // LINK CONTROLLER TO MODEL
        $this->userModel = new User($db);
    }

    public function home()
    {
        require_once '../views/home/home.php';
    }

    public function login()
    {
        require_once '../views/auth/Login.php';
    }

    public function signup()
    {
        require_once '../views/auth/Signup.php';
    }

    public function showLogin()
    {
        require_once '../views/auth/Login.php';
    }

    public function showSignup()
    {
        require_once '../views/auth/Signup.php';
    }

    public function logout()
    {
        session_destroy();
//        header("Location: index.php?action=home");
        require_once '../views/home/home.php';

        exit;
    }

    public function authenticate()
    {
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
//            header("Location: index.php?action=login");
            require_once '../views/auth/Login.php';

            exit;
        }

        $email = trim($_POST['email'] ?? '');
        $password = $_POST['password'] ?? '';

        if (empty($email) || empty($password)) {
            $_SESSION['error'] = "Please fill in all fields";
//            header("Location: index.php?action=login");
            require_once '../views/auth/Login.php';

            exit;
        }

        $this->userModel->email = $email;

        if (!$this->userModel->emailExists()) {
            $_SESSION['error'] = "Email not found";
//            header("Location: index.php?action=login");
            require_once '../views/auth/Login.php';

            exit;
        }

        if (!$this->userModel->verifyPassword($password)) {
            $_SESSION['error'] = "Invalid password";
//            header("Location: index.php?action=login");
            require_once '../views/auth/Login.php';

            exit;
        }

        $_SESSION['user_id'] = $this->userModel->id;
        $_SESSION['user_name'] = $this->userModel->name;
        $_SESSION['user_email'] = $this->userModel->email;

//        header("Location: index.php?action=home");
        require_once '../views/home/home.php';

        exit;
    }

    public function register()
    {
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
//            header("Location: index.php?action=signup");
            require_once '../views/auth/Signup.php';

            exit;
        }

        $name = trim($_POST['name'] ?? '');
        $email = trim($_POST['email'] ?? '');
        $password = $_POST['password'] ?? '';
        $confirmPassword = $_POST['confirm_password'] ?? '';

        if (!$name || !$email || !$password || !$confirmPassword) {
            $_SESSION['error'] = "Please fill in all fields";
//            header("Location: index.php?action=signup");
            require_once '../views/auth/Signup.php';
            exit;
        }

        if ($password !== $confirmPassword) {
            $_SESSION['error'] = "Passwords do not match";
//            header("Location: index.php?action=signup");
            require_once '../views/auth/Signup.php';

            exit;
        }

        if (strlen($password) < 6) {
            $_SESSION['error'] = "Password must be at least 6 characters";
//            header("Location: index.php?action=signup");
            require_once '../views/auth/Signup.php';

            exit;
        }

        $this->userModel->email = $email;

        if ($this->userModel->emailExists()) {
            $_SESSION['error'] = "Email already registered";
//            header("Location: index.php?action=signup");
            require_once '../views/auth/Signup.php';

            exit;
        }

        $this->userModel->name = $name;
        $this->userModel->password = $password;

        if ($this->userModel->create()) {
            $_SESSION['success'] = "Registration successful. Please login.";
            require_once '../views/auth/Login.php';
//            header("Location: index.php?action=login");
            exit;
        }

        $_SESSION['error'] = "Registration failed";
//        header("Location: index.php?action=signup");
        require_once '../views/auth/Signup.php';

        exit;
    }
}
