<ul class="nav nav-pills">
    <li role="presentation" class="active"><a href="index.php?page=1">Home</a></li>
    <li role="presentation"><a href="index.php?page=2">Upload</a></li>
    <li role="presentation"><a href="index.php?page=3">Gallery</a></li>
    <li role="presentation"><a href="index.php?page=4">Registration</a></li>
    
    <?php 
        if (isset($_SESSION['registered_user'])): 
    ?>
    <li role="presentation" style="float: right;">
        <span style="color: white; padding: 10px 15px; display: inline-block;">
            Welcome, <?php echo $_SESSION['registered_user']; ?>
        </span>
    </li>
    <li role="presentation" style="float: right;">
        <a href="index.php?page=logout" style="color: #ff6b6b;">Logout</a>
    </li>
    <?php 
        endif; 
    ?>
</ul>