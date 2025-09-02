<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="./css/bootstrap.css">
    <link rel="stylesheet" href="./css/style.css">
    <title>My site</title>
</head>
<body>
    <div class = "container">
        <div class="row">
            <header class = "col-sm-12 col-md-12 col-lg-12">

            </header>
        </div>
        <div class="row">
            <nav class="col-sm-12 col-md-12 col-lg-12">
            <?php
                include_once ("./pages/menu.php");
                include_once ("./pages/functions.php");
            ?>
            </nav>
        </div>
        <div class="row">
            <section class="col-sm-12 col-md-12 col-lg-12">
            <?php
                if(isset($_GET['page']))
                {
                    $page = $_GET['page'];
                    if ($page == 1)
                        include_once ('./pages/home.php');
                    else if ($page == 2)
                        include_once ('./pages/upload.php');
                    else if ($page == 3)
                        include_once ('./pages/gallery.php');
                    else if ($page == 4)
                        include_once ('./pages/registration.php');
                }
            ?>
            </section>
        </div>
    </div>

    <script src="./js/bootstrap.min.js"></script>
</body>
</html>