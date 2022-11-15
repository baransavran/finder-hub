<?php include('inc_security.php'); ?>
<?php include('inc_header.php'); ?>
<?php include('inc_navigation.php'); ?>
<?php include('inc_mysql_connect.php'); ?>

<?php $currentPage = 'devices' ?>
<?php include('inc_projects_main.php'); ?>


<?php
$sqlDevice = $mysqli->query("SELECT modem.*,facility.name AS facility_name FROM modem INNER JOIN facility ON facility.id = modem.facility_id WHERE facility.project_id = $project_id");
$deviceList = array();
while ($row = mysqli_fetch_array($sqlDevice, MYSQLI_ASSOC)) {
    $deviceList[] = $row;
}
?>


<body>

    <div class="row mb-3 m-2">
        <div class="col-8">
            <h4>Devices</h4>
        </div>
        <div class="col-3">
            <div class="input-group">
                <div class="input-group-prepend shadow">
                    <span class="input-group-text" id="basic-addon1">Search</span>
                </div>
                <input type="text" class="form-control shadow" placeholder="Device ID" aria-label="device-id" aria-describedby="basic-addon1">
            </div>
        </div>
        <div class="col-1">
            <button class="btn btn-secondary shadow" type="button" data-bs-toggle="offcanvas" data-bs-target="#offcanvasTop" aria-controls="offcanvasTop">Add Device</button>
        </div>
        <div class="offcanvas offcanvas-end" tabindex="-1" id="offcanvasRight" aria-labelledby="offcanvasRightLabel">
            <div class="offcanvas-header">
                <h5 id="offcanvasRightLabel">Offcanvas right</h5>
                <button type="button" class="btn-close text-reset" data-bs-dismiss="offcanvas" aria-label="Close"></button>
            </div>
            <div class="offcanvas-body">
                ...
            </div>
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
                <th scope="col">(Del)</th>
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
                echo '<td>' . 'X' . '</td>';
                echo '</tr>';
            }
            ?>
        </tbody>
    </table>

</body>
<style>
    /*
    table {
        margin: 10px;
    }

    th {
        border-bottom: 1px solid #000;
        padding-left: 8px;
        padding-right: 8px;
    }

    td {
        border-bottom: 1px solid #666;
        color: #000;
    }

    tr:nth-child(even) {
        background-color: #f2f2f2;
    }

    tr:hover {
        background-color: lightblue;
    }
    */
</style>
<?php include('inc_footer.html'); ?>