<?php include('inc_security.php'); ?>
<?php include('inc_mysql_connect.php'); ?>



<?php $currentPage = 'buildings' ?>
<?php include('inc_header.php'); ?>
<?php include('inc_navigation.php'); ?>
<?php include('inc_projects_main.php'); ?>

<?php
if ($_POST["action"] == "register") {

    $formProjectid = $mysqli->real_escape_string(trim($_POST["projectid"]));
    $formBuildingName = $mysqli->real_escape_string(trim($_POST["name"]));
    $formRiskType = $mysqli->real_escape_string(trim($_POST["risk_type"]));
    $formUsageType = $mysqli->real_escape_string(trim($_POST["usage_type"]));
    $formSubEndDate = $mysqli->real_escape_string(trim($_POST["sub_end_date"]));
    $formCountry = $mysqli->real_escape_string(trim($_POST["country"]));
    $formCity = $mysqli->real_escape_string(trim($_POST["city"]));
    $formAddress = $mysqli->real_escape_string(trim($_POST["address"]));
    $formCoords = $mysqli->real_escape_string(trim($_POST["coords"]));


    $sql = "INSERT INTO  `facility` (`project_id`,`name`,`country`,`city`,`type`,`risk`,`address`,`location`,`sub_end`) VALUES ('$formProjectid','$formBuildingName','$formCountry','$formCity','$formUsageType','$formRiskType','$formAddress','$formCoords','$formSubEndDate')";

    if (mysqli_query($mysqli, $sql)) {
        echo '<script>alert("New device record added successfully!")</script>';
    } else {
        echo '<script>alert("An error occured!")</script>';
    }
}
if (isset($_GET['key'])) {
    $key = $_GET['key'];
    $key = decodeLink($key);
    if ($key["action"] == "delete") {
        $sql = "DELETE FROM `facility` WHERE id=" . $key['id'];
        if (mysqli_query($mysqli, $sql)) {
            echo '<script>alert("Device removed successfully!")</script>';
            echo '<script type="text/javascript">';
            echo 'window.location.href="pro_buildings.php?id=' . $project_id . '";';
            echo '</script>';
            echo '<noscript>';
            echo '<meta http-equiv="refresh" content="0;url=pro_buildings.php?id=' . $project_id . '" />';
            echo '</noscript>';
            exit;
        } else {
            echo '<script>alert("An error occured!")</script>';
        }
    }
}
?>

<?php
$sqlBuilding = $mysqli->query("SELECT facility.* FROM project, facility WHERE project.id = facility.project_id and project.id = $project_id");
$buildingList = array();
while ($row = mysqli_fetch_array($sqlBuilding, MYSQLI_ASSOC)) {
    $buildingList[] = $row;
}

$building_id = intval($_GET['sub-id']);
if (isset($_GET['sub-id'])) {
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
        echo '</noscript>';
        exit;
    }
}

?>

<?php
$sqlRisktype = $mysqli->query("SELECT `level` FROM risktype");
$risktypeList = array();
while ($row = mysqli_fetch_array($sqlRisktype, MYSQLI_ASSOC)) {
    $risktypeList[] = $row;
}
?>
<?php
$sqlUsagetype = $mysqli->query("SELECT `type` FROM usagetype");
$usagetypeList = array();
while ($row = mysqli_fetch_array($sqlUsagetype, MYSQLI_ASSOC)) {
    $usagetypeList[] = $row;
}
?>

<script>
    if (window.history.replaceState) {
        window.history.replaceState(null, null, window.location.href);
    }
</script>

<?php if (!isset($_GET['sub-id'])) { ?>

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
                    <input type="text" class="form-control shadow" placeholder="Building" aria-label="building-search" aria-describedby="basic-addon1">
                </div>
            </div>
            <?php if ($_SESSION["is_superuser"] or $_SESSION["is_projectmanager"]) { ?>
                <div class="col-auto">
                    <button class="btn btn-primary" type="button" data-bs-toggle="offcanvas" data-bs-target="#offcanvasRight" aria-controls="offcanvasRight">Add Building</button>

                    <div class="offcanvas offcanvas-end" tabindex="-1" id="offcanvasRight" aria-labelledby="offcanvasRightLabel">
                        <div class="offcanvas-header">
                            <h5 class="offcanvas-title" id="offcanvasRightLabel">Add New Building</h5>
                            <button type="button" class="btn-close" data-bs-dismiss="offcanvas" aria-label="Close"></button>
                        </div>
                        <div class="offcanvas-body">
                            <div>
                                <form action="pro_buildings.php?id=<?php echo $project_id; ?>" method="POST">
                                    <div><input type="hidden" name="action" value="register"></div>
                                    <div><input type="hidden" name="projectid" value="<?php echo $project_id; ?>"></div>
                                    <div class="mb-3">
                                        <label for="name" class="form-label">Building Name</label>
                                        <input type="text" class="form-control" id="name" name="name" required>
                                    </div>
                                    <div class="mb-3">
                                        <label for="risk_type">Risk Status</label>
                                        <select class="form-select" id="risk_type" name="risk_type" required>
                                            <?php
                                            foreach ($risktypeList as $risk) {
                                                echo '<option value="' . $risk["level"] . '">' . $risk["level"] . '</option>';
                                            }
                                            ?>
                                        </select>
                                    </div>
                                    <div class="mb-3">
                                        <label for="usage_type">Usage Type</label>
                                        <select class="form-select" id="usage_type" name="usage_type" required>
                                            <?php
                                            foreach ($usagetypeList as $usage) {
                                                echo '<option value="' . $usage["type"] . '">' . $usage["type"] . '</option>';
                                            }
                                            ?>
                                        </select>
                                    </div>
                                    <div class="mb-3">
                                        <label for="sub_end_date" class="form-label">Subscription End Date</label>
                                        <input type="date" class="form-control" id="sub_end_date" name="sub_end_date" required>
                                    </div>
                                    <div class="mb-3">
                                        <label for="country" class="form-label">Country</label>
                                        <input type="text" class="form-control" id="country" name="country" required>
                                    </div>
                                    <div class="mb-3">
                                        <label for="city" class="form-label">City</label>
                                        <input type="text" class="form-control" id="city" name="city" required>
                                    </div>
                                    <div class="mb-3">
                                        <label for="address" class="form-label">Address</label>
                                        <textarea rows="3" class="form-control" id="address" name="address" required></textarea>
                                    </div>
                                    <div class="mb-3">
                                        <label for="coords" class="form-label">Latitude/Longitude</label>
                                        <input type="text" class="form-control" id="coords" name="coords">
                                    </div>
                                    <div class="d-flex justify-content-end">
                                        <button type="submit" class="btn btn-primary btn-block">Save</button>
                                    </div>
                                </form>
                            </div>
                        </div>
                    </div>
                </div>
            <?php } ?>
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
                    <?php if ($_SESSION["is_superuser"] or $_SESSION["is_projectmanager"]) {
                        echo "<th scope='col'></th>";
                    } ?>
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
                    echo '<td class="">' . '<a class="btn btn-dark btn-sm p-1" href="?id=' . $project_id . '&sub-id=' . $building["id"] . '" role="button">Details</a>' . '</td>';
                    if ($_SESSION["is_superuser"] or $_SESSION["is_projectmanager"]) {
                        echo '<td>';
                        $delete_key = encodeLink($building["id"], "delete");
                ?>
                        <a class="btn btn-light fa-solid fa-trash-can p-auto" style="color:red" onclick="return confirm('Are you sure to delete the record?')" href="pro_buildings.php?id=<?php echo $project_id . '&key=' . $delete_key; ?>"></a>
                <?php
                        echo '</td>';
                    }
                    echo '</tr>';
                }
                ?>
            </tbody>
        </table>
    </body>
<?php } else { ?>

    <body>
        <div class="container row pt-2">
            <div class="col-2" style="min-width: 150px;">
                <div class="card">
                    <div class="card-body">
                        <h5 class="card-title"><?php echo $building_id;?></h5>
                        <p class="card-text">Some quick example text to build on the card title and make up the bulk of the card's content.</p>
                    </div>
                    <ul class="list-group list-group-flush">
                        <li class="list-group-item">An item</li>
                        <li class="list-group-item">A second item</li>
                        <li class="list-group-item">A third item</li>
                    </ul>
                    <div class="card-body">
                        <a href="#" class="card-link">Card link</a>
                        <a href="#" class="card-link">Another link</a>
                    </div>
                </div>
            </div>
            <div class="col-10">
                selam
            </div>
        </div>
    </body>
<?php } ?>





<style>
</style>
<?php include('inc_footer.html'); ?>