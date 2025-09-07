<?php
session_start();
$users = "./pages/users.txt";

function register($name, $pass, $email)
{
    $name = trim(htmlspecialchars($name));
    $pass = trim(htmlspecialchars($pass));
    $email = trim(htmlspecialchars($email));

    if($name == '' || $pass == '' || $email == '')
    {
        echo "<h3><span style = 'color:red;'>Fill all required fields</span></h3>"; 
        return false;
    }
    else if (strlen($name) < 3 || strlen($name) > 30 || strlen($pass) < 3 || strlen($pass) > 30)
    {
        echo "<h3><span style = 'color:red;'>name and pass must be from 3 to 30 symbols</span></h3>";
        return false; 
    }

    global $users;

    $file = fopen($users, 'a+');
    while($line = fgets($file, 128))
    {
        $readname = substr($line, 0, strpos($line, ':'));
        if ($readname == $name)
        {
            echo "<h3><span style = 'color:red;'>Such login already exists</span></h3>"; 
            return false;
        }        
    }
    $line = $name. ':'.md5($pass).':'.$email."\r\n";
    fputs($file, $line);
    fclose($file);
    return true;
}

function login($name, $pass)
{
    $name = trim(htmlspecialchars($name));
    $pass = trim(htmlspecialchars($pass));

    if ($name == '' || $pass == '') {
        $_SESSION['login_error'] = "Fill all required fields";
        return false;
    }

    global $users;

    if (!file_exists($users)) {
        $_SESSION['login_error'] = "Users file not found";
        return false;
    }

    $file = fopen($users, 'r');
    $found = false;
    
    while ($line = fgets($file, 128)) {
        $line = trim($line);
        if (empty($line)) continue;
        
        $parts = explode(':', $line);
        if (count($parts) >= 3) {
            $readname = $parts[0];
            $readpass = $parts[1];
            
            if ($readname == $name && $readpass == md5($pass)) {
                $found = true;
                break;
            }
        }
    }
    fclose($file);

    if ($found) {
        $_SESSION['registered_user'] = $name;
        $_SESSION['login_time'] = time();
        return true;
    } else {
        $_SESSION['login_error'] = "Invalid login or password";
        return false;
    }
}

function isLoggedIn()
{
    return isset($_SESSION['registered_user']);
}

function logout()
{
    session_unset();
    session_destroy();
    echo '<script>window.location = "index.php?page=1";</script>';
}
?>