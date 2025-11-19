<?php
$loginError = "";
if (isset($_POST['login'])) {
    $email = trim($_POST['l_email'] ?? '');
    $password = $_POST['l_password'] ?? '';
    $users = readJsonFile($usersFile);

    $found = null;

    foreach ($users as $u) {
        if (strtolower($u['email']) === strtolower($email)) {
            $found = $u;
            break;
        }
    }

    if (!$found || !password_verify($password, $found['password'])) {
        $loginError = "Email və ya şifrə yanlışdır.";
    } else {
        $_SESSION['user'] = [
            'id' => $found['id'],
            'name' => $found['name'],
            'email' => $found['email']
        ];

        setcookie('user', json_encode($_SESSION['user']), time() + 60 * 60 * 24 * 30, "/");

        header("Location: index.php?admin");
        exit;
    }
}