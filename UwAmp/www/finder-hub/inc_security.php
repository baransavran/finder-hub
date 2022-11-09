<?php

if(!isset($_SESSION)){
    session_start();
}
// $_SESSION['baran'] = "SAVRAN";
// print_r($_SESSION);

if(!$_SESSION["logged-in"]){
    header("Location: login.php");
    exit;
}
?>