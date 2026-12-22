<?php
class AuthController
{
    public function login()
    {
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            header('Location: index.php?page=business&mode=login');
            exit;
        }

        $email    = trim($_POST['email'] ?? '');
        $password = trim($_POST['password'] ?? '');

        // Same checks as business.js, repeated on the server
        if (strlen($password) < 6) {
            $_SESSION['login_error'] = 'Password must be at least 6 characters';
            header('Location: index.php?page=business&mode=login');
            exit;
        }
        if ($email === '' || !filter_var($email, FILTER_VALIDATE_EMAIL)) {
            $_SESSION['login_error'] = 'Enter a valid email address';
            header('Location: index.php?page=business&mode=login');
            exit;
        }

        // TODO: check email + password against the database here

        // Logged in: new session id, then save the user in the session
        session_regenerate_id(true);
        $_SESSION['user_email'] = $email;

        // Cookie: remember the email for 30 days if the box was ticked
        if (isset($_POST['remember'])) {
            setcookie('remember_email', $email, [
                'expires'  => time() + 60 * 60 * 24 * 30,
                'path'     => '/',
                'httponly' => true,
                'samesite' => 'Lax',
            ]);
        } else {
            setcookie('remember_email', '', ['expires' => time() - 3600, 'path' => '/']);
        }

        header('Location: index.php?page=dashboard');
        exit;
    }

    public function logout()
    {
        $_SESSION = [];

        // Delete the session cookie
        $params = session_get_cookie_params();
        setcookie(session_name(), '', [
            'expires'  => time() - 3600,
            'path'     => $params['path'],
            'httponly' => true,
            'samesite' => 'Lax',
        ]);

        session_destroy();
        header('Location: index.php?page=business&mode=login');
        exit;
    }
}
