<?php include('inc_security.php'); ?>
<?php include('inc_mysql_connect.php'); ?>



<?php $currentPage = 'buildings' ?>
<?php include('inc_header.php'); ?>
<?php include('inc_navigation.php'); ?>
<?php include('inc_projects_main.php'); ?>

<?php
$sqlBuilding = $mysqli->query("SELECT facility.* FROM project, facility WHERE project.id = facility.project_id and project.id = $project_id");
$buildingList = array();
while ($row = mysqli_fetch_array($sqlBuilding, MYSQLI_ASSOC)) {
    $buildingList[] = $row;
}

$building_id = intval($_GET['sub-id']);
if(isset($_GET['sub-id'])){
    $check = 0;
    foreach ($buildingList as $building) {
        if ($building_id == $building["id"]) {
            $check = 1;
        }
    }
    if (!$check) {
        echo '<script type="text/javascript">';
        echo 'window.location.href="403.php";';
        echo '</script>';
        echo '<noscript>';
        echo '<meta http-equiv="refresh" content="0;url=403.php" />';
        echo '</noscript>'; exit;
    }
}

//print_r($buildingList)
?>

<?php if(!isset($_GET['sub-id'])) { ?>
<body>
    <div class="row mb-3 m-2 justify-content-between">
        <div class="col">
            <h4>Buildings</h4>
        </div>
        <div class="col-auto">
            <div class="input-group">
                <div class="input-group-prepend shadow">
                    <span class="input-group-text" id="basic-addon1">Search</span>
                </div>
                <input type="text" class="form-control shadow" placeholder="Device ID" aria-label="device-id" aria-describedby="basic-addon1">
            </div>
        </div>
        <?php if($_SESSION["is_superuser"] or $_SESSION["is_projectmanager"]){ ?>
        <div class="col-auto">
        <button class="btn btn-primary" type="button" data-bs-toggle="offcanvas" data-bs-target="#offcanvasRight" aria-controls="offcanvasRight">Add Building</button>

        <div class="offcanvas offcanvas-end" tabindex="-1" id="offcanvasRight" aria-labelledby="offcanvasRightLabel">
            <div class="offcanvas-header">
                <h5 class="offcanvas-title" id="offcanvasRightLabel">Offcanvas right</h5>
                <button type="button" class="btn-close" data-bs-dismiss="offcanvas" aria-label="Close"></button>
            </div>
            <div class="offcanvas-body">
                ...
            </div>
        </div>
        </div>
        <?php }?>
    </div>
    </div>
    <table class="table table-hover shadow">
        <?php print_r($project_id) ?>
        <thead>
            <tr>
                <th scope="col">Name</th>
                <th scope="col">Country</th>
                <th scope="col">City</th>
                <th scope="col">Type</th>
                <th scope="col">Risk Level</th>
                <th scope="col"></th>
                <th scope="col"></th>
            </tr>
        </thead>
        <tbody>
            <?php
            foreach ($buildingList as $building) {
                echo '<tr>';
                echo '<td scope="row position-relative">' . $building["name"] . '</td>';
                echo '<td>' . $building["country"] . '</td>';
                echo '<td>' . $building["city"] . '</td>';
                echo '<td>' . $building["type"] . '</td>';
                echo '<td>' . $building["risk"] . '</td>';
                echo '<td>' . '<a class="btn btn-dark" href="?id='.$project_id.'&sub-id='.$building["id"].'" role="button">Details</a>' . '</td>';
                echo '<td>';
                echo '<button type="button" class="btn btn-light fa-spin-hover">';
                echo '<i class="fa-solid fa-trash-can" style="color: red;"></i>';
                echo '</button>';
                echo '</td>';
                echo '</tr>';
            }
            ?>
        </tbody>
    </table>
</body>
<?php } else { ?>
<body>
Selm
</body>
<?php } ?>





<style>
</style>
<?php include('inc_footer.html'); ?>