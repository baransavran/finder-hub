<?php include('inc_security.php'); ?>
<?php include('inc_header.php'); ?>
<?php include('inc_navigation.php'); ?>
<?php include('inc_mysql_connect.php'); ?>

<?php $currentPage = 'general' ?>
<?php include('inc_projects_main.php'); ?>


<body>
    <div class="card shadow" style="margin: 20px 1vw 10px 1vw">
        <ul class="list-group list-group-flush mt-2 mb-2">
            <li class="list-group-item">
                <div class="row">
                    <div class="col">
                        <h5 class="card-title">Project Name</h5>
                        <p class="card-text">Proje adı 1</p>
                    </div>
                    <div class="col">
                        <h5 class="card-title">Project Manager</h5>
                        <p class="card-text">Proje sorumlusu 1</p>
                    </div>
                </div>
            </li>
            <li class="list-group-item">
                <div class="row">
                    <div class="col">
                        <h5 class="card-title">Max User</h5>
                        <p class="card-text">1234</p>
                    </div>
                    <div class="col">
                        <h5 class="card-title">Date Created</h5>
                        <p class="card-text">01.01.1970</p>
                    </div>
                </div>
            </li>
        </ul>
    </div>
    <div class="card shadow" style="margin: 20px 1vw 10px 1vw">
        <div class="card-header">Information</div>
        <ul class="list-group list-group-flush mt-2 mb-2">
            <li class="list-group-item">
                <div class="row">
                    <div class="col">
                        <h5 class="card-title">Sales Representative</h5>
                        <p class="card-text">baran1</p>
                    </div>
                    <div class="col">
                        <h5 class="card-title">Phone Number</h5>
                        <p class="card-text">123</p>
                    </div>
                    <div class="col">
                        <h5 class="card-title">E-Mail</h5>
                        <p class="card-text">baran@zom.tr</p>
                    </div>
                </div>
            </li>
            <li class="list-group-item">
                <div class="row">
                    <div class="col">
                        <h5 class="card-title">Technical Manager</h5>
                        <p class="card-text">baran1</p>
                    </div>
                    <div class="col">
                        <h5 class="card-title">Phone Number</h5>
                        <p class="card-text">123</p>
                    </div>
                    <div class="col">
                        <h5 class="card-title">E-Mail</h5>
                        <p class="card-text">baran@zom.tr</p>
                    </div>
                </div>
            </li>
            <li class="list-group-item">
                <div class="row">
                    <div class="col">
                        <h5 class="card-title">Project Supervisor</h5>
                        <p class="card-text">baran1</p>
                    </div>
                    <div class="col">
                        <h5 class="card-title">Phone Number</h5>
                        <p class="card-text">123</p>
                    </div>
                    <div class="col">
                        <h5 class="card-title">E-Mail</h5>
                        <p class="card-text">baran@zom.tr</p>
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