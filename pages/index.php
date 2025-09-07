<?php
session_start();

// Обработка входа
if (isset($_POST['loginbtn'])) 
{
    require_once './pages/functions.php';
    $result = login($_POST['login'], $_POST['pass']);
    
    if ($result) 
        echo '<script>window.location = "index.php?page=1";</script>';
    else 
        echo '<script>window.location = "index.php?page=4";</script>';
    
    exit();
}

// Обработка выхода
if (isset($_GET['page']) && $_GET['page'] == 'logout') 
{
    require_once './pages/functions.php';
    logout();
    exit();
}

?>