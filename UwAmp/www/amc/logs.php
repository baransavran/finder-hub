<?php include('inc_security.php'); ?>
<?php include('inc_header.php'); ?>
<?php include('inc_navigation.php'); ?>
<?php include('inc_mysql_connect.php'); ?>

<body id="logs-body">
	<div class="container-fluid p-0">

		<h2>Data Log</h2>

		<?php
		$sql = "SELECT * FROM changelogger";
		$result = $mysqli->query($sql);

		echo "<table style='margin:20px'>";
		echo "<tr>
		<th>#</th>
		<th>TimeOccured</th>
		<th>AlarmS</th>
		<th>FailureS</th>
		<th>TestButtonS</th>
		<th>SignalStr</th>
		<th>Counter</th>
		<th>Version</th>
		<th>PaneleData</th>
		<th>Identity</th>
		</td>";
		while ($row = mysqli_fetch_array($result, MYSQLI_ASSOC)) {
			echo '<tr>';
			echo '<td>' . $row["logid"] . '</td>';
			echo '<td>' . $row["TimeOccured"] . '</td>';
			echo '<td>' . $row["AlarmS"] . '</td>';
			echo '<td>' . $row["FailureS"] . '</td>';
			echo '<td>' . $row["TestButtonS"] . '</td>';
			echo '<td>' . $row["SignalStr"] . '</td>';
			echo '<td>' . $row["Counter"] . '</td>';
			echo '<td>' . $row["Version"] . '</td>';
			echo '<td>' . $row["PaneleData"] . '</td>';
			echo '<td>' . $row["Identity"] . '</td>';
			echo '</tr>';
		}

		$mysqli->close();
		?>

		</td>
	</div>
	<style type="text/css">
			table {
				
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
				background-color: coral;
			}
		</style>
</body>
<?php include('inc_footer.html'); ?>