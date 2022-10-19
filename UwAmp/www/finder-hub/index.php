<?php include('header.html'); ?>
<?php include('navigation.html'); ?>

<?php
$page = $_SERVER['PHP_SELF'];
$sec = "5";
?>
<meta http-equiv="refresh" content="<?php echo $sec ?>;URL='<?php echo $page ?>'">

<?php
$mysqli = new mysqli("localhost", "root", "root", "finder");
if ($dbcon->connect_errno > 0) {
	die("<b>DB Connection Error:</b> " . $dbcon->connect_error);
}

$sqlStatus = $mysqli->query("SELECT `Identity`,`Active`,`Fire`,`Malfunction` FROM changelogger ORDER BY logid DESC LIMIT 1");

$records = array();
while ($row = mysqli_fetch_array($sqlStatus, MYSQLI_ASSOC)) {
	$records[] = $row;
}
?>

<body id="panele">
	<div class="container-fluid bg-light">
		<div class="device-hud">
			<div class="row">
				<div class="col-md-6">
					<div class="device-window border border-success">
						<div class="bg-success">
							<p class="text-white text-center p-1">Active</p>
						</div>
						<div>
							<ul>
								<p>
									<?php
									foreach ($records as $record) {
										if ($record["Active"]) {
											echo '<li class="text-dark device-list">' . $record["Identity"] . '</li>';
										}
									}
									?>
								</p>
							</ul>
						</div>
					</div>
				</div>
				<div class="col-md-6">
					<div class="device-window border border-danger">
						<div class="bg-danger">
							<p class="text-white text-center p-1">Alarm</p>
						</div>
						<div>
							<ul>
								<p>
									<?php
									foreach ($records as $record) {
										if ($record["Fire"]) {
											echo '<li class="text-dark device-list">' . $record["Identity"] . '</li>';
										}
									}
									?>
								</p>
							</ul>
						</div>
					</div>
				</div>
				<div class="col-md-6">
					<div class="device-window border border-warning">
						<div class="bg-warning">
							<p class="text-white text-center p-1">Malfunction</p>
						</div>
						<div>
							<ul>
								<?php
								foreach ($records as $record) {
									if ($record["Malfunction"]) {
										echo '<li class="text-dark device-list">' . $record["Identity"] . '</li>';
									}
								}
								?>
							</ul>
						</div>
					</div>
				</div>
				<div class="col-md-6">
					<div class="device-window border border-secondary">
						<div class="bg-secondary">
							<p class="text-white text-center p-1">Offline</p>
						</div>
						<div>
							<ul>
								<?php
								foreach ($records as $record) {
									if (!$record["Active"]) {
										echo '<li class="text-dark device-list">' . $record["Identity"] . '</li>';
									}
								}
								?>
							</ul>
						</div>
					</div>
				</div>
			</div>
		</div>
	</div>
</body>
<style>
	.device-window {
		border-radius: 5px;
		box-shadow: 0px 0px 5px 1px rgba(0, 0, 0, 0.2);
		box-sizing: border-box;
		height: 48vh;
		margin-bottom: 1vh;
		margin-top: 1vh;
		overflow: auto;
		background-color: #fff;
	}

	.device-list {
		padding: 10px;
	}
</style>

<?php include('footer.html'); ?>