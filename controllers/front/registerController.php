<?php
$registerError = "";
if (isset($_POST['register'])) {
    $name = trim($_POST['r_name'] ?? '');
    $email = trim($_POST['r_email'] ?? '');
    $password = $_POST['r_password'] ?? '';

    if ($name === '' || $email === '' || $password === '') {
        $registerError = "Bütün xanaları doldurun.";
    } else {
        $users = readJsonFile($usersFile);
        $exists = false;

        foreach ($users as $u) {
            if (strtolower($u['email']) === strtolower($email)) {
                $exists = true;
                break;
            }
        }

        if ($exists) {
            $registerError = "Bu email ilə artıq qeydiyyat var.";
        } else {
            $newId = count($users);
            $users[] = [
                'id' => $newId,
                'name' => $name,
                'email' => $email,
                'password' => password_hash($password, PASSWORD_DEFAULT)
            ];

            writeJsonFile($usersFile, $users);

            $_SESSION['user'] = [
                'id' => $newId,
                'name' => $name,
                'email' => $email
            ];

            setcookie('user', json_encode($_SESSION['user']), time() + 60 * 60 * 24 * 30, "/");

            header("Location: index.php?page=admin");
            exit;
        }
    }
}