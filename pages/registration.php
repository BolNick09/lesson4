<h3>Registration</h3>

<?php

if (isset($_SESSION['login_error'])) 
    {
    echo "<div class='alert alert-danger'>" . $_SESSION['login_error'] . "</div>";
    unset($_SESSION['login_error']);
}
if (!isset($_POST['regbtn']))
{
?>
<form action="index.php?page=4" method="POST">
    <div class="form-group">
        <label for = "login">Login:</label>
        <input type="text" class= "form-control" name = login>
    </div>
    <div class="form-group">
        <label for = "pass1">Password</label>
        <input type="password" class= "form-control" name = pass1>
    </div>
    <div class="form-group">
        <label for = "pass2">Confirm password</label>
        <input type="password" class= "form-control" name = pass2>
    </div>
    <div class="form-group">
        <label for = "email">Email</label>
        <input type="email" class= "form-control" name = email>
    </div>

    <button type="submit" class = "btn btn-primary" name = "regbtn">Register</button>
</form>
<?php
}
else
{
    if (register($_POST['login'],$_POST['pass1'], $_POST['email']))
    {
        echo "<h3><span style = 'color:green;'>New user added</span></h3>";
    }
}
?>