<?php
if(!isset($_SESSION)) {
    session_start();
}
?>
<?php include('inc_mysql_connect.php'); ?>
<?php 
if($_POST["email"] and $_POST["password"]){
    $email = $mysqli->real_escape_string(trim($_POST["email"]));
    $password = $mysqli->real_escape_string(trim($_POST["password"]));

    $sqlLogin = $mysqli->query("SELECT `*` FROM `user` WHERE `password`='$password' AND `email`='$email' LIMIT 1");
    $resultLogin = mysqli_fetch_array($sqlLogin, MYSQLI_ASSOC);
    
    if(sizeof($resultLogin)>0){
        $user_id = $resultLogin['id'];
        $sqlGetRole = $mysqli->query("SELECT DISTINCT `roles`.`user_type` FROM `user`,`roles` WHERE `user`.`id` = `roles`.`user_id` AND `user`.id = '$user_id'");

        $_SESSION["logged-in"] = 1;
        $_SESSION["user_name"] = $resultLogin["name"];
        $_SESSION["user_id"] = $user_id;
        $_SESSION["is_superuser"] = 0;
        while ($row = mysqli_fetch_array($sqlGetRole, MYSQLI_ASSOC)) {
            if($row['user_type']=='superuser'){
                $_SESSION["is_superuser"] = 1;
            }
        }
        header("Location: index.php");
        exit;

    } else {
        $user_error = 1;
    }
}
if($_GET["action"] == "logout"){
    unset($_SESSION["logged-in"]);
    unset($_SESSION["user_name"]);
    unset($_SESSION["user_id"]);
    unset($_SESSION["is_superuser"]);
    unset($_SESSION["is_projectmanager"]);
    session_destroy();
}
?>
<?php include('inc_header.php'); ?>
<body>
    <div class="text-center m-auto container">
        <div class="row">
            <div class="col">
                <form class="shadow p-4" action="<?php $_PHP_SELF ?>" method="POST">
                    <img class="mb-4" src="assets/img/logo.jfif" alt="" height="100vh">
                    <h1 class="h3 mb-3 fw-normal">Please sign in</h1>

                    <div class="form-floating mb-2">
                        <input type="email" class="form-control" id="floatingInput" name="email" placeholder="name@example.com">
                        <label for="floatingInput">Email address</label>
                    </div>
                    <div class="form-floating mb-2">
                        <input type="password" class="form-control" id="floatingPassword" name="password" placeholder="Password">
                        <label for="floatingPassword">Password</label>
                    </div>
                    <div class="checkbox mb-3">
                        <label>
                            <input type="checkbox" value="remember-me"> Remember me
                        </label>
                    </div>
                    <?php if($user_error){  ?>
                    <div class="alert-danger alert">Wrong e-mail or password</div>
                    <?php } ?>
                    <input class="w-100 btn btn-lg btn-primary" type="submit" value="Sign in"></input>
                </form>
            </div>
        </div>
    </div>
</body>

<style>
    body {
        padding-left: 0px;
    }

    .text-center {
        text-align: center !important;
        max-width: 400px
    }
</style>

<?php include('inc_footer.html'); ?>