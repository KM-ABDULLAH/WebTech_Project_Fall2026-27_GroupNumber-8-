<?php
require_once __DIR__ . '/../config/Database.php';
require_once __DIR__ . '/../models/Business.php';
class SignupController
{
    public function index()
    {
        $errors = [];
        $old = [];

        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $fields = ['business', 'type', 'city', 'address', 'name', 'phone', 'email'];
            foreach ($fields as $f) {
                $old[$f] = trim($_POST[$f] ?? '');
                if ($old[$f] === '') {
                    $errors[] = 'Please fill in all fields.';
                    break;
                }
            }
            $pass  = $_POST['pass'] ?? '';
            $pass2 = $_POST['pass2'] ?? '';

            if (!preg_match('/^01[0-9]{9}$/', $old['phone'] ?? '')) $errors[] = 'Phone must be 11 digits, starting with 01.';
            if (!filter_var($old['email'] ?? '', FILTER_VALIDATE_EMAIL)) $errors[] = 'Enter a valid email address.';
            if (strlen($pass) < 6)  $errors[] = 'Password must be at least 6 characters.';
            if ($pass !== $pass2)   $errors[] = 'Passwords missmatched. Use the same password.';
            if (!isset($_POST['terms'])) $errors[] = 'You must agree to the terms and conditions.';

            if (!$errors && Business::findByEmail($old['email'])) {
                $errors[] = 'An account with this email already exists.';
            }

            if (!$errors) {
                Business::create($old + ['pass' => $pass]);
                $_SESSION['login_error'] = 'Account created! Please log in.';
                header('Location: index.php?page=business&mode=login');
                exit;
            }
        }

        require __DIR__ . '/../views/signup.php';
    }
    // here I used ajax
    public function checkEmail()
    {
        $email = trim($_GET['email'] ?? '');

        if (Business::findByEmail($email)) {
            echo 'This email is already registered.';
        }
    }
}
