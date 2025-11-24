<?php
session_start();

require_once __DIR__ . '/config/app.php';
require_once __DIR__ . '/helpers/main.php';


$usersFile = "storage/users.txt";
$newsFile = "storage/products.txt";


$page = $_GET['page'] ?? 'home';

if (isset($_GET['prefix']) && $_GET['prefix'] == 'admin' && isset($_SESSION['user'])) {
    if (isset($_GET['menu'], $_GET['page'])) {
        $menu = $_GET['menu'];
        $page = $_GET['page'];
        $path = 'pages/back/' . $menu . '/' . $page . '.php';
        $pathController = 'controllers/back/' . $menu . 'Controller.php';
    } else {
        $path = 'pages/back/errors/404.php';
    }
} else {
    $path = 'pages/front/' . $page . '.php';

    $pathController = 'controllers/front/' . $page . 'Controller.php';
}

if (file_exists($pathController)) {
    require_once $pathController;
}

if (!file_exists($path)) {
    $path = 'pages/front/errors/404.php';
}

?>

<!doctype html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Məhsullar</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css" rel="stylesheet">

</head>
<body>
<?php
require_once __DIR__ . '/pages/header.php';
require_once $path;

?>
</body>
</html>
