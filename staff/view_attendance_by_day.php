<?php
	include"./assets/includes/_config.php";
	include"./assets/includes/head.php";
	session_start();
	if(!isset($_SESSION["stfid"]))
	{
		header("location:login.php");
	}
	require_once('attendance/classes/actions.class.php');
	$actionClass = new Actions();
?>
<?php
	$stdid=$_GET["id"];
	$date=$_GET["date"];

	$sql="select * from tbl_attendance where stdid='{$stdid}' and class_date='{$date}'";
	$res=$con->query($sql);
	$row=$res->fetch_assoc();
	if(empty($row)){
		header("location:error.php");
	}

	$sql="select * from tbl_student where stdid='{$stdid}'";
	$res=$con->query($sql);
	$row=$res->fetch_assoc();
	if(empty($row)){
		header("location:error.php");
	}else{
		$class_id=$row["stdcls"];
	}

	if(!empty($date)){
		$m = date('m', strtotime($date));
		$y = date('Y', strtotime($date));
		$class_month=$y."-".$m;
	}
?>
<html>
	<head>
		<title>STAFF</title>
	</head>
	<body>
		<header>
		<?php include "./assets/includes/nav.php"; ?>
		</header>
		<div class='container-fluid mb-5'>
			<div class='row'>
				<div class='col-md-12'>
					<div class='row'>
						<div class='col-md-3'>
							<div class='row'>
							<?php include "./assets/includes/sidebar.php"; ?>
							</div>
						</div>
						<div class='col-md-9 mt-3'>
							<nav aria-label="breadcrumb" data-aos='fade-down' data-aos-delay='50'>
								<ol class="breadcrumb">
									<li class="breadcrumb-item"><a href="index.php" class='text-decoration-none'>Home</a></li>
									<li class="breadcrumb-item"><a href='view_attendance_report.php?class_id=<?php echo $class_id;?>&class_month=<?php echo $class_month; ?>' class='text-decoration-none'>View Attendance Report</a></li>
									<li class="breadcrumb-item active" aria-current="page">View Attendance Report of <?php echo date_user_format($date); ?> </li>
								</ol>
							</nav>
							<?php 
								$studentList = $actionClass->attendanceStudentByDay($stdid, $date);
								// $stringRepresentation= json_encode($studentList);
								// echo $stringRepresentation;
							?>
							<form action="" id="manage-attendance" autocomplete='off'>
								<div class="row justify-content-center">
									<div class="col-lg-12 col-md-12 col-sm-12 col-12">
										<?php if(!empty($stdid) && !empty($date)): ?>
											<div class="card shadow mb-3" data-aos='fade-up' data-aos-delay='250'>
												<div class="card-body">
													<div class="container-fluid">
														<div class="px-2 py-2 text-center bg-primary text-light fw-bolder"><?= date("d", strtotime($date)) ?> <?= date("F", strtotime($date)) ?> <?= date("Y", strtotime($class_month)) ?></div>
														<div class="table-responsive position-relative">
															<table id="attendance-rpt-tbl" class="table table-bordered table-striped table-hover">
																<thead>
																	<tr class="bg-primary bg-opacity-75">
																		<th class="text-center bg-primary text-light" style="width:300px !important">STUDENT</th>
																		<?php 
																			$sql="select * from tbl_period";
																			$res=$con->query($sql);
																			$periodall=$res->fetch_all();
																		?>
																		<?php for($i=1; $i <= count($periodall); $i++): ?>
																			<th class="text-center bg-transparent text-light" style="width:80px !important">PERIOD - <?=  $i ?></th>
																		<?php endfor; ?>
																		<th class="text-center bg-primary text-light">TP</th>
																		<th class="text-center bg-primary text-light">TL</th>
																		<th class="text-center bg-primary text-light">TA</th>
																		<th class="text-center bg-primary text-light">TH</th>
																	</tr>
																</thead>
																<tbody>
																	<?php if(!empty($studentList) && is_array($studentList)): ?>
																	<?php foreach($studentList as $row): ?>
																		<tr class="student-row">
																			<td class="px-2 py-1 text-dark-emphasis fw-bold">
																				<input type="hidden" name="stdid[]" value="<?= $row['stdid'] ?>">
																				<?= $row['stdname'] ?>
																			</td>
																			<?php 
																			$tp = 0;
																			$tl = 0;
																			$ta = 0;
																			$th = 0;
																			?>
																			<?php for($i=1; $i <= count($periodall); $i++): ?>
																				<td class="text-center px-2 py-1 text-dark-emphasis">
																					<?php
																						if(!empty($row['attendance'][$date]) && is_array($row['attendance'][$date])){

																							// $stringRepresentation= json_encode($row['attendance'][$date]['period'][$i]['status'] ?? '');
																							// echo $stringRepresentation;
																							
																							switch(($row['attendance'][$date]['period'][$i]['status'] ?? '')){
																								case 1:
																									echo "<span class='text-success fw-bold'>Present</span>";
																									$tp += 1;
																									break;
																								case 2:
																									echo "<span class='text-body-emphasis fw-bold'>Late</span>";
																									$tl += 1;
																									break;
																								case 3:
																									echo "<span class='text-danger fw-bold'>Absent</span>";
																									$ta += 1;
																									break;
																								case 4:
																									echo "<span class='text-primary fw-bold'>Holiday</span>";
																									$th += 1;
																									break;
																							}
																						}
																					?>
																				</td>
																			<?php endfor; ?>
																			<th class="text-center bg-secondary text-light"><?= $tp ?></th>
																			<th class="text-center bg-secondary text-light"><?= $tl ?></th>
																			<th class="text-center bg-secondary text-light"><?= $ta ?></th>
																			<th class="text-center bg-secondary text-light"><?= $th ?></th>
																		</tr>
																		
																	<?php endforeach; ?>
																	<?php else: ?>
																		<tr>
																			<td colspan="<?= count($periodall) + 5 ?>" class="px-2 py-1 text-center">STUDENT NOT FOUND</td>
																		</tr>
																	<?php endif; ?>
																</tbody>
																<?php if(!empty($studentList) && is_array($studentList)): ?>
																<tfoot>
																	<tr>
																		<th class='bg-primary text-light text-center'>STAFF</th>
																		<?php for($i=1; $i <= count($periodall); $i++): ?>
																			<th class="text-center px-2 py-1 text-dark-emphasis bg-light">
																				<?php
																					if(!empty($row['attendance'][$date]) && is_array($row['attendance'][$date])){
																						$stfid=$row['attendance'][$date]['period'][$i]['staff'] ?? '';
																						$sql="select * from tbl_staff where stfid='{$stfid}'";
																						$res=$con->query($sql);
																						$stf=$res->fetch_assoc();
																						echo "<span class='text-body-emphasis fw-bold'>{$stf["stfreg"]}</span>";
																					}
																				?>
																			</th>
																		<?php endfor; ?>
																	</tr>
																</tfoot>
																<?php endif; ?>
															</table>
														</div>
													</div>
												</div>
											</div>
											<div class="card shadow mb-3" data-aos='fade-up' data-aos-delay='150'>
												<div class="card-body">
													<div class="container-fluid">
														<div class="row">
															<div class="col-md-12 col-sm-12 mt-2">
																<fieldset>
																	<legend class="h6"><strong>Staff Info:</strong></legend>
																	<div class="ps-4">
																	<?php for($i=1; $i <= count($periodall); $i++):
																					if(!empty($row['attendance'][$date]) && is_array($row['attendance'][$date])){
																						$stfid=$row['attendance'][$date]['period'][$i]['staff'] ?? '';
																						$sql="select * from tbl_staff stf inner join tbl_department dep on stf.stfdep=dep.depid where stf.stfid='{$stfid}'";
																						$res=$con->query($sql);
																						$stf=$res->fetch_assoc();
																						echo"<div>PERIOD - $i =><span class='text-success fw-bold'> {$stf["stfreg"]} </span>-<span class='ms-1'> {$stf["stfname"]} ({$stf["depname"]})</span></div>";
																					}
																			endfor; 
																		?>
																	</div>
																</fieldset>
															</div>
														</div>
													</div>
												</div>
											</div>
										<?php endif; ?>
									</div>
								</div>
							</form>
							
						</div>
					</div>
				</div>
			</div>
		</div>
		<?php include "./assets/includes/foot.php"; ?>
		<script src="attendance/assets/js/script.js"></script>
	</body>
</html>