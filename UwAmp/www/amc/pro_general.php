<?php include('inc_security.php'); ?>
<?php include('inc_mysql_connect.php'); ?>




<?php $currentPage = 'general' ?>
<?php include('inc_header.php'); ?>
<?php include('inc_navigation.php'); ?>
<?php include('inc_projects_main.php'); ?>

<?php
$sqlProject = $mysqli->query("SELECT * FROM project WHERE id=$project_id");
$project = mysqli_fetch_array($sqlProject, MYSQLI_ASSOC);
?>

<body>
    <div class="card shadow" style="margin: 20px 1vw 10px 1vw">
        <ul class="list-group list-group-flush mt-2 mb-2">
            <li class="list-group-item">
                <div class="row">
                    <div class="col">
                        <h5 class="card-title">Project Name</h5>
                        <p class="card-text"><?php echo $project['name'] ?></p>
                    </div>
                    <div class="col">
                        <h5 class="card-title">Project Manager</h5>
                        <p class="card-text"><?php echo $project['man_name'] ?></p>
                    </div>
                </div>
            </li>
            <li class="list-group-item">
                <div class="row">
                    <div class="col">
                        <h5 class="card-title">Max User</h5>
                        <p class="card-text"><?php echo $project['max_user'] ?></p>
                    </div>
                    <div class="col">
                        <h5 class="card-title">Date Created</h5>
                        <p class="card-text"><?php echo $project['creation_date'] ?></p>
                    </div>
                </div>
            </li>
        </ul>
    </div>
    <div class="card shadow" style="margin: 20px 1vw 10px 1vw">
        <div class="card-header">Authorities</div>
        <ul class="list-group list-group-flush mt-2 mb-2">
            <li class="list-group-item">
                <div class="row">
                    <div class="col">
                        <h5 class="card-title">Sales Representative</h5>
                        <p class="card-text"><?php echo $project['sales_name'] ?></p>
                    </div>
                    <div class="col">
                        <h5 class="card-title">Phone Number</h5>
                        <p class="card-text"><?php echo $project['sales_no'] ?></p>
                    </div>
                    <div class="col">
                        <h5 class="card-title">E-Mail</h5>
                        <p class="card-text"><?php echo $project['sales_mail'] ?></p>
                    </div>
                </div>
            </li>
            <li class="list-group-item">
                <div class="row">
                    <div class="col">
                        <h5 class="card-title">Technical Responsible</h5>
                        <p class="card-text"><?php echo $project['tech_name'] ?></p>
                    </div>
                    <div class="col">
                        <h5 class="card-title">Phone Number</h5>
                        <p class="card-text"><?php echo $project['tech_no'] ?></p>
                    </div>
                    <div class="col">
                        <h5 class="card-title">E-Mail</h5>
                        <p class="card-text"><?php echo $project['tech_mail'] ?></p>
                    </div>
                </div>
            </li>
            <li class="list-group-item">
                <div class="row">
                    <div class="col">
                        <h5 class="card-title">Project Manager</h5>
                        <p class="card-text"><?php echo $project['man_name'] ?></p>
                    </div>
                    <div class="col">
                        <h5 class="card-title">Phone Number</h5>
                        <p class="card-text"><?php echo $project['man_no'] ?></p>
                    </div>
                    <div class="col">
                        <h5 class="card-title">E-Mail</h5>
                        <p class="card-text"><?php echo $project['man_mail'] ?></p>
                    </div>
                </div>
            </li>
        </ul>
    </div>
</body>

<style>
    .list-group-item{
        padding: 12px;
    }
</style>
<?php include('inc_footer.html'); ?>