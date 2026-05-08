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
									<li class="breadcrumb-item active" aria-current="page">View Attendance Report</li>
								</ol>
							</nav>
							<?php
								// $studentList = $actionClass->list_student();
								$classList = $actionClass->list_class();
								$class_id = $_GET['class_id'] ?? "";
								$class_month = $_GET['class_month'] ?? "";
								$studentList = $actionClass->attendanceStudentsMonthly($class_id, $class_month);
								// $stringRepresentation= json_encode($studentList);
								// echo $stringRepresentation;
								$monthLastDay = 0;
								if(!empty($class_month)){
									$m = date('m', strtotime($class_month)); 
									$y = date('Y', strtotime($class_month)); 
									$monthLastDay =cal_days_in_month(CAL_GREGORIAN,$m,$y);
								}
								//echo $monthLastDay;
							?>
							<form action="" id="manage-attendance" autocomplete='off'>
								<div class="row justify-content-center">
									<div class="col-lg-12 col-md-12 col-sm-12 col-12">
										<div id="msg"></div>
										<div class="card shadow mb-3" data-aos='fade-up' data-aos-delay='50'>
											<div class="card-body rounded-0">
												<div class="container-fluid">
													<div class="row align-items-end">
														<div class="col-lg-7 col-md-10 col-sm-12 col-12 input-group-sm" data-aos='fade' data-aos-delay='250'>
															<label for="class_id" class="form-label">CLASS</label>
															<select name="class_id" id="class_id" class="form-control" required="required">
																<option value="" disabled <?= empty($class_id) ? "selected" : "" ?>>SELECT CLASS</option>
																<?php if(!empty($classList) && is_array($classList)): ?>
																<?php foreach($classList as $row): ?>
																	<option value="<?= $row['clsid'] ?>" <?= (isset($class_id) && $class_id == $row['clsid']) ? "selected" : "" ?>><?= $row['clsname'] ?></option>
																<?php endforeach; ?>
																<?php endif; ?>
															</select>
														</div>
														<div class="col-lg-5 col-md-4 col-sm-12 col-12 input-group-sm" data-aos='fade' data-aos-delay='500'>
															<label for="class_month" class="form-label">MONTH</label>
															<input type="month" name="class_month" id="class_month" title='yyyy-mm' min="2000-12" max="2050-12" class="form-control" value="<?= $class_month ?? '' ?>" required="required">
														</div>
													</div>
												</div>
											</div>
										</div>
										<?php if(!empty($class_id) && !empty($class_month)): ?>
											<div class="card shadow mb-3" data-aos='fade-up' data-aos-delay='150'>
												<div class="card-body">
													<div class="container-fluid">
														<div class="row">
															<div class="col-md-6 col-sm-12 mt-2">
																<fieldset>
																	<legend class="h6"><strong>NOTE:</strong></legend>
																	<div class="ps-4">
																		<div><span class="text-success fw-bold">P</span> <span class="ms-1">= Present</span></div>
																		<div><span class="text-danger fw-bold">A</span> <span class="ms-1">= Absent</span></div>
																		<div><span class="text-primary fw-bold">H</span> <span class="ms-1">= Holiday</span></div>
																	</div>
																</fieldset>
															</div>
														</div>
													</div>
												</div>
											</div>
											
											<div class="card shadow mb-3" data-aos='fade-up' data-aos-delay='250'>
												<div class="card-body">
													<div class="container-fluid">
														<div class="px-2 py-2 text-center bg-primary text-light fw-bolder"><?= date("F", strtotime($class_month)) ?> <?= date("Y", strtotime($class_month)) ?></div>
														<div class="table-responsive position-relative">
															<table id="attendance-rpt-tbl" class="table table-bordered table-striped table-hover">
																<thead>
																	<tr class="bg-primary bg-opacity-75">
																		<th class="text-center bg-primary text-light" style="width:300px !important">STUDENTS</th>
																		<?php for($i=1; $i <= $monthLastDay; $i++): ?>
																			<th class="text-center bg-transparent text-light" style="width:80px !important"><?= $i ?></th>
																		<?php endfor; ?>
																		<th class="text-center bg-primary text-light">TP</th>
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
																			<?php for($i=1; $i <= $monthLastDay; $i++): ?>
																				<td class="text-center px-2 py-1 text-dark-emphasis">
																					<?php
																						$i = str_pad($i, 2, 0, STR_PAD_LEFT);
																						$p=0;
																						$a=0;
																						$h=0;
																						$result = "";
																						if(!empty($row['attendance'][$class_month."-".$i]) && is_array($row['attendance'][$class_month."-".$i])){
																							foreach ($row['attendance'][$class_month."-".$i]['period'] as $key => $value) {
																								switch(($value['status'])){
																									case 1:
																										$p += 1;
																										break;
																									case 2:
																										$p += 1;
																										break;
																									case 3:
																										$a += 1;
																										break;
																									case 4:
																										$h += 1;
																										break;
																								}

																								if($p>=3){
																									$result="1";
																								}elseif ($a>=3){
																									$result="2";
																								}elseif ($h==5) {
																									$result="3";
																								}else{
																									$result = "";
																								}
																							}
																						}
																						$date=$class_month."-".$i;
																						switch(($result)){
																							case 1:
																								echo "<a href='view_attendance_by_day.php?id={$row["stdid"]}&date={$date}' class='text-decoration-none'><span class='text-success fw-bold'>P</span></a>";
																								$tp += 1;
																								break;
																							case 2:
																								echo "<a href='view_attendance_by_day.php?id={$row["stdid"]}&date={$date}' class='text-decoration-none'><span class='text-danger fw-bold'>A</span></a>";
																								$ta += 1;
																								break;
																							case 3:
																								echo "<a href='view_attendance_by_day.php?id={$row["stdid"]}&date={$date}' class='text-decoration-none'><span class='text-primary fw-bold'>H</span></a>";
																								$th += 1;
																								break;
																						}
																					?>
																				</td>
																			<?php endfor; ?>
																			<th class="text-center bg-secondary text-light"><?= $tp ?></th>
																			<th class="text-center bg-secondary text-light"><?= $ta ?></th>
																			<th class="text-center bg-secondary text-light"><?= $th ?></th>
																		</tr>
																		
																	<?php endforeach; ?>
																	<?php else: ?>
																		<tr>
																			<td colspan="<?= $monthLastDay + 4 ?>" class="px-2 py-1 text-center">NO STUDENT LISTED YET</td>
																		</tr>
																	<?php endif; ?>
																</tbody>
																<?php if(!empty($studentList) && is_array($studentList)): ?>
																<!-- <tfoot>
																	<tr>
																		<th class='bg-primary text-light text-center'>STAFF</th>
																		<?php //for($i=1; $i <= $monthLastDay; $i++): ?>
																			<th class="text-center px-2 py-1 text-dark-emphasis bg-light">
																				<?php
																					// $i = str_pad($i, 2, 0, STR_PAD_LEFT);
																					// if(($row['attendance'][$class_month."-".$i] ?? ''))
																					// {
																					// 	echo "<span class='text-body-emphasis fw-bold'>{$row["stfid"]}</span>";
																					// }
																				?>
																			</th>
																		<?php //endfor; ?>
																	</tr>
																</tfoot> -->
																<?php endif; ?>
															</table>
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
		<script>
			$(document).ready(function(){
				$('#class_id, #class_month').change(function(e){
					var class_id = $('#class_id').val()
					var class_month = $('#class_month').val()
					location.replace(`./view_attendance_report.php?class_id=${class_id}&class_month=${class_month}`)
				})
			})
		</script>
	</body>
</html>