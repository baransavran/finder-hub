<?php include('inc_security.php'); ?>
<?php include('inc_mysql_connect.php'); ?>

<?php
$page = $_SERVER['PHP_SELF'];
$sec = "5";
?>
<?php
$user_id = $_SESSION['user_id'];
$sqlProject = $mysqli->query("SELECT project.* FROM project, roles WHERE project.id = roles.project_id AND roles.user_id='$user_id'");
$projectList = array();
while ($row = mysqli_fetch_array($sqlProject, MYSQLI_ASSOC)) {
    $projectList[] = $row;
}
print_r($projectList);

$project_id = intval($_GET['id']);

if (!$project_id) {
    $project_id = $projectList[0]['id'];
} else {
    $check = 0;
    foreach ($projectList as $project) {
        if ($project_id == $project["id"]) {
            $check = 1;
        }
    }
    if (!$check) {
        header("Location: users.php");
    }
}
?>

<?php
//print_r($_SESSION)
?>


<?php include('inc_navigation.php'); ?>
<?php include('inc_header.php'); ?>



<body id="body-users">
    <div class="m-2 shadow-sm">
        <select class="form-select form-select-lg mb-3" id="project-select" onchange="window.location = this.value">
            <?php
            foreach ($projectList as $project) {
            ?>
                <option value="users.php?id=<?php echo $project['id']; ?>" <?php if ($project_id == $project['id']) {
                                                                                echo " selected";
                                                                            } ?>><?php echo $project['name']; ?> </option>
            <?php
            }
            ?>
        </select>
    </div>
</body>
<style>
</style>

<?php include('inc_footer.html'); ?>