<?php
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
        echo strlen($name);
        echo strlen($pass); 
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
    $line = $name. ':'.md5($pass).':'.$email.'\r\n';
    fputs($file, $line);
    fclose($file);
    return true;
}

?>