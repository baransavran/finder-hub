<?php
$user_id = $_SESSION['user_id'];
if ($_SESSION["is_superuser"]) {
    $sqlProjects = $mysqli->query("SELECT project.id,project.name FROM project");
} else {
    $sqlProjects = $mysqli->query("SELECT project.id,project.name FROM project, roles WHERE project.id = roles.project_id AND roles.user_id='$user_id'");
}
$projectList = array();
while ($row = mysqli_fetch_array($sqlProjects, MYSQLI_ASSOC)) {
    $projectList[] = $row;
}


if (count($projectList) < 1) {
    echo '<script type="text/javascript">';
    echo 'window.location.href="403.php";';
    echo '</script>';
    echo '<noscript>';
    echo '<meta http-equiv="refresh" content="0;url=403.php" />';
    echo '</noscript>';
    exit;
}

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
        echo '<script type="text/javascript">';
        echo 'window.location.href="403.php";';
        echo '</script>';
        echo '<noscript>';
        echo '<meta http-equiv="refresh" content="0;url=403.php" />';
        echo '</noscript>';
        exit;
    }
}
/*
$options = array();
while ($row = mysqli_fetch_array($sqlSetProject, MYSQLI_ASSOC)) {
    $options[] = $row;
}
print_r($options[0]['name'])
*/
$_SESSION["is_projectmanager"] = 0;
$sqlProjectRole = $mysqli->query("SELECT * FROM `roles` WHERE `user_id`=" . $user_id . " AND `project_id`=" . $project_id);
while ($row = mysqli_fetch_array($sqlProjectRole, MYSQLI_ASSOC)) {
    if ($row["user_type"] == "project_manager") {
        $_SESSION["is_projectmanager"] = 1;
    }
}

?>
<div class="container-fluid p-0">
    <?php if (count($projectList) > 1) { ?>
        <div class="m-2 shadow-sm">
            <select class="form-select form-select-lg mb-3" id="project-select" onchange="window.location = this.value">
                <?php
                foreach ($projectList as $project) {
                ?>
                    <option value="pro_general.php?id=<?php echo $project['id']; ?>" <?php if ($project_id == $project['id']) {
                                                                                            echo " selected";
                                                                                        } ?>><?php echo $project['name']; ?> </option>
                <?php
                }
                ?>
            </select>
        </div>
    <?php } ?>
    <ul class="nav nav-tabs" id="myTab">
        <li class="nav-item">
            <a class="nav-link text-secondary <?php if ($currentPage == 'general') {
                                                    echo " active";
                                                } ?>" id="general-tab" href="pro_general.php?id=<?= $project_id ?>">General</a>
        </li>
        <li class="nav-item">
            <a class="nav-link text-secondary <?php if ($currentPage == 'devices') {
                                                    echo " active";
                                                } ?>" id="device-tab" href="pro_devices.php?id=<?= $project_id ?>">Device List</a>
        </li>
        <li class="nav-item">
            <a class="nav-link text-secondary <?php if ($currentPage == 'messages') {
                                                    echo " active";
                                                } ?>" id="messages-tab" href="pro_messages.php?id=<?= $project_id ?>">Messages</a>
        </li>
        <li class="nav-item">
            <a class="nav-link text-secondary <?php if ($currentPage == 'buildings') {
                                                    echo " active";
                                                } ?>" id="buildings-tab" href="pro_buildings.php?id=<?= $project_id ?>">Buildings</a>
        </li>
    </ul>
</div>