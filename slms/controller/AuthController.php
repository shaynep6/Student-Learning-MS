
<?php

class AuthController {

    private $user;

    public function __construct($db) {
        $this->user = new User($db);
    }

    public function register() {

        if($_SERVER['REQUEST_METHOD'] === 'POST') {

            $name = trim($_POST['name'] ?? '');
            $email = trim($_POST['email'] ?? '');
            $password = $_POST['password'] ?? '';

            if($name === '' ||
               !filter_var($email, FILTER_VALIDATE_EMAIL) ||
               strlen($password) < 8) {

                $_SESSION['error'] =
                    "Please provide valid information. Password must be at least 8 characters.";

                return;
            }

            if($this->user->register($name, $email, $password)) {

                $_SESSION['success'] =
                    "Account created successfully! You can now log in.";

                header("Location: index.php?page=login");
                exit;

            } else {

                $_SESSION['error'] = "Email is already registered.";
            }
        }

        require 'view/register.php';
    }

    public function login() {

        if($_SERVER['REQUEST_METHOD'] === 'POST') {

            $email = trim($_POST['email'] ?? '');
            $password = $_POST['password'] ?? '';

            $account = $this->user->login($email, $password);

            if($account) {

                session_regenerate_id(true);

                $_SESSION['user_id'] = $account['id'];
                $_SESSION['name'] = $account['name'];
                $_SESSION['email'] = $account['email'];
                $_SESSION['role'] = $account['role'];

                header("Location: index.php?page=dashboard");
                exit;

            } else {

                $_SESSION['error'] = "Incorrect email or password.";
            }
        }

        require 'view/login.php';
    }

    public function logout() {

        $_SESSION = [];

        if(ini_get("session.use_cookies")) {

            $params = session_get_cookie_params();

            setcookie(
                session_name(),
                '',
                time() - 42000,
                $params['path'],
                $params['domain'],
                $params['secure'],
                $params['httponly']
            );
        }

        session_destroy();

        header("Location: index.php?page=login");
        exit;
    }
}
