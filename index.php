<?php
session_start();

function readJsonFile($file)
{
    if (!file_exists($file)) file_put_contents($file, json_encode([]));
    $json = file_get_contents($file);
    $arr = json_decode($json, true);
    return is_array($arr) ? $arr : [];
}

function writeJsonFile($file, $arr)
{
    file_put_contents($file, json_encode($arr, JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE));
}

$usersFile = "storage/users.txt";
$newsFile = "storage/news.txt";

require_once 'controllers/front/registerController.php';

require_once 'controllers/front/loginControllers.php';

require_once 'controllers/front/logautControllers.php';


//$page = $_GET['page'] ?? 'home';
//
//$path = 'pages/' . $page . '.php';
//
//if (!file_exists($path)){
//    $path = 'pages/404.php';
//}


require_once 'pages/back/admin.php';

require_once 'pages/front/home.php';