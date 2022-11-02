<?php
$mysqli = new mysqli("localhost", "root", "root", "finder");
if ($dbcon->connect_errno > 0) {
    die("<b>DB Connection Error:</b> ". $dbcon->connect_error);
}
?>