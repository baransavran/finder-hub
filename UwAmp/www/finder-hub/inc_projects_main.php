<?php
$sqlProject = $mysqli->query("SELECT `name`,`id` FROM project");
$projectList = array();
while ($row = mysqli_fetch_array($sqlProject, MYSQLI_ASSOC)) {
    $projectList[] = $row;
}

$project_id = intval($_GET['id']);
if (!$project_id) {
    $project_id = $projectList[0]['id'];
}


echo "Project id:" . $project_id;

//SELECT * FROM modem INNER JOIN facility ON facility.id = modem.facility_id WHERE facility.project_id = 1
/*
$options = array();
while ($row = mysqli_fetch_array($sqlSetProject, MYSQLI_ASSOC)) {
    $options[] = $row;
}
print_r($options[0]['name'])
*/

?>
    <div class="container-fluid p-0">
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
        <ul class="nav nav-tabs" id="myTab">
            <li class="nav-item">
                <a class="nav-link text-secondary <?php if ($currentPage == 'general') {echo " active";} ?>" id="general-tab" href="pro_general.php?id=<?=$project_id?>">General</a>
            </li>
            <li class="nav-item">
                <a class="nav-link text-secondary <?php if ($currentPage == 'devices') {echo " active";} ?>" id="device-tab" href="pro_devices.php?id=<?=$project_id?>">Device List</a>
            </li>
            <li class="nav-item">
                <a class="nav-link text-secondary <?php if ($currentPage == 'messages') {echo " active";} ?>" id="messages-tab" href="pro_messages.php?id=<?=$project_id?>">Messages</a>
            </li>
        </ul>


    </div>
