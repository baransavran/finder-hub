<?php include('header.html'); ?>
<?php include('navigation.html'); ?>
<?php include('mysql_connect.php'); ?>

<?php
$sqlProject = $mysqli->query("SELECT `name`,`id` FROM project");
$projectList = array();
while ($row = mysqli_fetch_array($sqlProject, MYSQLI_ASSOC)) {
    $projectList[] = $row;
}


$project_id = intval($_GET['id']);

if(!$project_id){
    $project_id = $projectList[0]['id'];
}

echo "Proje id:".$project_id;


//SELECT * FROM modem INNER JOIN facility ON facility.id = modem.facility_id WHERE facility.project_id = 1
/*
$options = array();
while ($row = mysqli_fetch_array($sqlSetProject, MYSQLI_ASSOC)) {
    $options[] = $row;
}
print_r($options[0]['name'])
*/

?>

<body id="projects-body">
    <div class="container-fluid p-0">

        <div>
            <select id="project-select" onchange="window.location = this.value">
            <?php
            foreach($projectList as $project){
                ?>
                <option value="projects.php?id=<?php echo $project['id']; ?>" <?php if($project_id==$project['id']){echo " selected";} ?>>
                 <?php echo $project['name']; ?> </option>
            <?php
            }
            ?>
            </select>
        </div>


    </div>
    <style type="text/css">
    </style>
</body>
<?php include('footer.html'); ?>