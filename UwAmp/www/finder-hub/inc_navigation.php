<?php

?>

<nav class="navbar navbar-expand-lg navbar-dark" id="sideNav" style="background-color: #003366;">
    <a class="navbar-brand js-scroll-trigger" href="#page-top">
        <span class="d-block d-lg-none">Finder</span>
        <span class="d-none d-lg-block"><img class="img-fluid img-profile rounded-circle mx-auto mb-2" src="assets/img/logo.jfif" alt="..." /></span>
    </a>
    <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarResponsive" aria-controls="navbarResponsive" aria-expanded="false" aria-label="Toggle navigation"><span class="navbar-toggler-icon"></span></button>
    <div class="collapse navbar-collapse" id="navbarResponsive">
        <ul class="navbar-nav">
            <li class="nav-item"><a class="nav-link js-scroll-trigger" href="/finder-hub/index.php">HUB</a></li>
            <li class="nav-item"><a class="nav-link js-scroll-trigger" href="/finder-hub/logs.php">Logs</a></li>
            <li class="nav-item"><a class="nav-link js-scroll-trigger" href="/finder-hub/pro_general.php">Projects</a></li>
            <?php if($_SESSION["is_project_member"]==true){ ?>
            <li class="nav-item"><a class="nav-link js-scroll-trigger" href="/finder-hub/users.php">Users</a></li>
            <?php } ?>
        </ul>
    </div>
</nav>