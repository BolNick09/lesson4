<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>
<body>
    <div>Home</div>

    <?php if (!isset($_SESSION['registered_user'])): ?>
    <form action="index.php" method="POST" class="form-inline" style="margin: 10px 0;">
        <div class="form-group">
            <input type="text" class="form-control" name="login" placeholder="Login" required>
        </div>
        <div class="form-group">
            <input type="password" class="form-control" name="pass" placeholder="Password" required>
        </div>
        <button type="submit" class="btn btn-primary" name="loginbtn">Login</button>
    </form>
    <?php else: ?>
    <p style="color: green;">Welcome, <?php echo $_SESSION['registered_user']; ?>!</p>
    <?php endif; ?>
</body>
</html>