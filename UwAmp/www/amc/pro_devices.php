<?php include('inc_security.php'); ?>
<?php include('inc_mysql_connect.php'); ?>



<?php $currentPage = 'devices' ?>
<?php include('inc_header.php'); ?>
<?php include('inc_navigation.php'); ?>
<?php include('inc_projects_main.php'); ?>

<?php
if ($_POST["action"] == "register") {
    $formBuildingid = $mysqli->real_escape_string(trim($_POST["building_id"]));
    $formDeviceName = $mysqli->real_escape_string(trim($_POST["name"]));
    $formDeviceType = $mysqli->real_escape_string(trim($_POST["device_type"]));
    $formOtfNo = $mysqli->real_escape_string(trim($_POST["otf_no"]));
    $formOtfDate = $mysqli->real_escape_string(trim($_POST["otf_date"]));
    $formWaybillNo = $mysqli->real_escape_string(trim($_POST["waybill_no"]));
    $formWaybillDate = $mysqli->real_escape_string(trim($_POST["waybill_date"]));
    $formInvoiceNo = $mysqli->real_escape_string(trim($_POST["invoice_no"]));
    $formInvoiceDate = $mysqli->real_escape_string(trim($_POST["invoice_date"]));
    $formSerialNo = $mysqli->real_escape_string(trim($_POST["serial_no"]));

    $sql = "INSERT INTO  `modem` (`id`, `facility_id`, `name`, `type`, `otf_no`, `otf_date`, `waybill_no`, `waybill_date`, `invoice_no`, `invoice_date`) VALUES ('$formSerialNo' , '$formBuildingid', '$formDeviceName', '$formDeviceType', '$formOtfNo', '$formOtfDate', '$formWaybillNo', '$formWaybillDate', '$formInvoiceNo', '$formInvoiceDate')";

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
        $sql = "DELETE FROM `modem` WHERE id=" . $key['id'];
        if (mysqli_query($mysqli, $sql)) {
            echo '<script>alert("Device removed successfully!")</script>';
            echo '<script type="text/javascript">';
            echo 'window.location.href="pro_devices.php?id='.$project_id.'";';
            echo '</script>';
            echo '<noscript>';
            echo '<meta http-equiv="refresh" content="0;url=pro_devices.php?id='.$project_id.'" />';
            echo '</noscript>';
            exit;
        } else {
            echo '<script>alert("An error occured!")</script>';
        }
    }
}
?>

<?php
$sqlDevice = $mysqli->query("SELECT modem.*,facility.name AS facility_name FROM modem INNER JOIN facility ON facility.id = modem.facility_id WHERE facility.project_id = $project_id");
$deviceList = array();
while ($row = mysqli_fetch_array($sqlDevice, MYSQLI_ASSOC)) {
    $deviceList[] = $row;
}
?>

<?php
$sqlBuilding = $mysqli->query("SELECT `id`,`name` FROM facility WHERE `project_id` = $project_id");
$buildingList = array();
while ($row = mysqli_fetch_array($sqlBuilding, MYSQLI_ASSOC)) {
    $buildingList[] = $row;
}
?>

<?php
$sqlModemtype = $mysqli->query("SELECT `type` FROM modemtype");
$modemtypeList = array();
while ($row = mysqli_fetch_array($sqlModemtype, MYSQLI_ASSOC)) {
    $modemtypeList[] = $row;
}
?>

<script>
    if (window.history.replaceState) {
        window.history.replaceState(null, null, window.location.href);
    }
</script>

<body>

    <div class="row mb-3 m-2 justify-content-between">
        <div class="col">
            <h4>Devices</h4>
        </div>
        <div class="col-auto">
            <div class="input-group">
                <div class="input-group-prepend shadow">
                    <span class="input-group-text" id="basic-addon1">Search</span>
                </div>
                <input type="text" class="form-control shadow" placeholder="Device" aria-label="device-search" aria-describedby="basic-addon1">
            </div>
        </div>
        <?php if ($_SESSION["is_superuser"] or $_SESSION["is_projectmanager"]) { ?>
            <div class="col-auto">
                <button class="btn btn-primary" type="button" data-bs-toggle="offcanvas" data-bs-target="#offcanvasRight" aria-controls="offcanvasRight">Add Device</button>

                <div class="offcanvas offcanvas-end" tabindex="-1" id="offcanvasRight" aria-labelledby="offcanvasRightLabel">
                    <div class="offcanvas-header">
                        <h5 class="offcanvas-title" id="offcanvasRightLabel">Add New Device</h5>
                        <button type="button" class="btn-close" data-bs-dismiss="offcanvas" aria-label="Close"></button>
                    </div>
                    <div class="offcanvas-body">
                        <div>
                            <form action="pro_devices.php?id=<?php echo $project_id; ?>" method="POST">
                                <div><input type="hidden" name="action" value="register"></div>
                                <div class="mb-3">
                                    <label for="building_id">Building</label>
                                    <select class="form-select" id="building_id" name="building_id" required>
                                        <?php
                                        foreach ($buildingList as $building) {
                                            echo '<option value="' . $building["id"] . '">' . $building["name"] . '</option>';
                                        }
                                        ?>
                                    </select>
                                </div>
                                <div class="mb-3">
                                    <label for="name" class="form-label">Device Name</label>
                                    <input type="text" class="form-control" id="name" name="name" required>
                                </div>
                                <div class="mb-3">
                                    <label for="device_type">Device Type</label>
                                    <select class="form-select" id="device_type" name="device_type" required>
                                        <?php
                                        foreach ($modemtypeList as $modemtype) {
                                            echo '<option value="' . $modemtype["type"] . '">' . $modemtype["type"] . '</option>';
                                        }
                                        ?>
                                    </select>
                                </div>
                                <div class="mb-3">
                                    <label for="otf_no" class="form-label">OTF No</label>
                                    <input type="text" class="form-control" id="otf_no" name="otf_no" required>
                                </div>
                                <div class="mb-3">
                                    <label for="otf_date" class="form-label">OTF Date</label>
                                    <input type="date" class="form-control" id="otf_date" name="otf_date" required>
                                </div>
                                <div class="mb-3">
                                    <label for="waybill_no" class="form-label">Waybill No</label>
                                    <input type="text" class="form-control" id="waybill_no" name="waybill_no" required>
                                </div>
                                <div class="mb-3">
                                    <label for="waybill_date" class="form-label">Waybill Date</label>
                                    <input type="date" class="form-control" id="waybill_date" name="waybill_date" required>
                                </div>
                                <div class="mb-3">
                                    <label for="invoice_no" class="form-label">Invoice No</label>
                                    <input type="text" class="form-control" id="invoice_no" name="invoice_no" required>
                                </div>
                                <div class="mb-3">
                                    <label for="invoice_date" class="form-label">Invoice Date</label>
                                    <input type="date" class="form-control" id="invoice_date" name="invoice_date" required>
                                </div>
                                <div class="mb-3">
                                    <label for="serial_no" class="form-label">Serial No</label>
                                    <input type="text" class="form-control" id="serial_no" name="serial_no" required>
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
    <table class="table shadow">
        <?php print_r($project_id) ?>
        <thead>
            <tr>
                <th scope="col">ID</th>
                <th scope="col">Modem Name</th>
                <th scope="col">Modem Type</th>
                <th scope="col">Building</th>
                <th scope="col">OTF No</th>
                <th scope="col">OTF Date</th>
                <th scope="col">Waybill No</th>
                <th scope="col">Waybill Date</th>
                <th scope="col">Invoice No</th>
                <th scope="col">Invoice Name</th>
                <?php if($_SESSION["is_superuser"] or $_SESSION["is_projectmanager"]){
                echo "<th scope='col'></th>";
                }?>
            </tr>
        </thead>
        <tbody>
            <?php
            foreach ($deviceList as $device) {
                echo '<tr>';
                echo '<td scope="row">' . $device["id"] . '</td>';
                echo '<td>' . $device["name"] . '</td>';
                echo '<td>' . $device["type"] . '</td>';
                echo '<td>' . $device["facility_name"] . '</td>';
                echo '<td>' . $device["otf_no"] . '</td>';
                echo '<td>' . $device["otf_date"] . '</td>';
                echo '<td>' . $device["waybill_no"] . '</td>';
                echo '<td>' . $device["waybill_date"] . '</td>';
                echo '<td>' . $device["invoice_no"] . '</td>';
                echo '<td>' . $device["invoice_date"] . '</td>';
                if($_SESSION["is_superuser"] or $_SESSION["is_projectmanager"]){
                echo '<td>';
                $delete_key = encodeLink($device["id"], "delete");
            ?>
                <a class="btn btn-light fa-solid fa-trash-can" style="color:red" onclick="return confirm('Are you sure to delete the record?')" href="pro_devices.php?id=<?php echo $project_id . '&key=' . $delete_key; ?>"></a>
            <?php
                echo '</td>';}
                echo '</tr>';
            }
            ?>
        </tbody>
    </table>

</body>
<style>
</style>
<?php include('inc_footer.html'); ?>