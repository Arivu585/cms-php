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
									<li class="breadcrumb-item active" aria-current="page">Manage Attendance</li>
								</ol>
							</nav>
							<?php
								$classList = $actionClass->list_class();
								$periodList = $actionClass->list_period();
								$class_id = $_GET['class_id'] ?? "";
								$class_date = $_GET['class_date'] ?? "";
								$period = $_GET['period'] ?? "";
								$studentList = $actionClass->attendanceStudents($class_id, $class_date, $period);
							?>
							<?php
								//if(($_SESSION["flashdata"]["type"] == "success"))
								//{
								//	unset($_SESSION['flashdata']);
								//	flash("add_att","ATTENDANCE ADDED SUCCESSFULLY","primary");
								//}
								//flash('add_att');
							?>
							<form action="" id="manage-attendance">
								<div class="row justify-content-center">
									<div class="col-lg-12 col-md-12 col-sm-12 col-12">
										<div class="card shadow mb-3" data-aos='fade-up' data-aos-delay='50'>
											<div class="card-body rounded-0">
												<div class="container-fluid">
													<div class="row align-items-end">
														<div class="col-lg-4 col-md-10 col-sm-12 col-12 input-group-sm" data-aos='fade' data-aos-delay='250'>
															<label for="class_id" class="form-label">Class</label>
															<select name="class_id" id="class_id" class="form-control" required="required">
																<option value="" disabled <?= empty($class_id) ? "selected" : "" ?>>SELECT CLASS</option>
																<?php if(!empty($classList) && is_array($classList)): ?>
																<?php foreach($classList as $row): ?>
																	<option value="<?= $row['clsid'] ?>" <?= (isset($class_id) && $class_id == $row['clsid']) ? "selected" : "" ?>><?= $row['clsname'] ?></option>
																<?php endforeach; ?>
																<?php endif; ?>
															</select>
														</div>
														<div class="col-lg-4 col-md-10 col-sm-12 col-12 input-group-sm">
															<label for="period" class="form-label">Period</label>
															<select name="period" id="period" class="form-control" required="required">
																<option value="" disabled <?= empty($period) ? "selected" : "" ?>>SELECT PERIOD</option>
                                                                <?php if(!empty($periodList) && is_array($periodList)): ?>
																<?php foreach($periodList as $row): ?>
																	<option value="<?= $row['period'] ?>" startval="<?php echo $row["start"]; ?>" endval="<?php echo $row["end"]; ?>" <?= (isset($period) && $period == $row['period']) ? "selected" : "" ?>><?= $row['period'] ?> (<?= $row['start'] ?> - <?= $row['end'] ?>)</option>
																<?php endforeach; ?>
																<?php endif; ?>
															</select>
														</div>
														<div class="col-lg-4 col-md-4 col-sm-12 col-12 input-group-sm" data-aos='fade' data-aos-delay='500'>
															<label for="class_date" class="form-label">Date</label>
															<input type="date" name="class_date" id="class_date" class="form-control" value="<?= $class_date ?? '' ?>" required="required">
														</div>
													</div>
												</div>
											</div>
										</div>
										<?php if(!empty($class_id) && !empty($class_date)): ?>
										<div data-aos='fade-up' data-aos-delay='150'>
											<div class="card shadow mb-3">
												<div class="card-header rounded-0">
													<div class="card-title">Attendance Sheet</div>
												</div>
												<div class="card-body">
													<div class="container-fluid">
														<div class="table-responsive">
															<table id="attendance-tbl" class="table table-bordered">
																<colgroup>
																	<col width="40%">
																	<col width="15%">
																	<col width="15%">
																	<col width="15%">
																	<col width="15%">
																</colgroup>
																<thead class="bg-primary">
																	<tr>
																		<th class="text-center bg-transparent text-light">STUDENT's NAME</th>
																		<th class="text-center bg-transparent text-light">PRESENT</th>
																		<th class="text-center bg-transparent text-light">LATE</th>
																		<th class="text-center bg-transparent text-light">ABSENT</th>
																		<th class="text-center bg-transparent text-light">HOLIDAY</th>
																	</tr>
																</thead>
																<tbody>
																	<tr>
																		<th class="text-center px-2 py-1 text-dark-emphasis">Check/Uncheck All</th>
																		<th class="text-center px-2 py-1 text-dark-emphasis">
																			<div class="form-check d-flex w-100 justify-content-center">
																				<input class="form-check-input checkAll" type="checkbox" id="PCheckAll">
																				<label class="form-check-label" for="PCheckAll">
																				</label>
																			</div>
																		</th>
																		<th class="text-center px-2 py-1 text-dark-emphasis">
																			<div class="form-check d-flex w-100 justify-content-center">
																				<input class="form-check-input checkAll" type="checkbox" id="LCheckAll">
																				<label class="form-check-label" for="LCheckAll">
																				</label>
																			</div>
																		</th>
																		<th class="text-center px-2 py-1 text-dark-emphasis">
																			<div class="form-check d-flex w-100 justify-content-center">
																				<input class="form-check-input checkAll" type="checkbox" id="ACheckAll">
																				<label class="form-check-label" for="ACheckAll">
																				</label>
																			</div>
																		</th>
																		<th class="text-center px-2 py-1 text-dark-emphasis">
																			<div class="form-check d-flex w-100 justify-content-center">
																				<input class="form-check-input checkAll" type="checkbox" id="HCheckAll">
																				<label class="form-check-label" for="HCheckAll">
																				</label>
																			</div>
																		</th>
																	</tr>
																	<?php if(!empty($studentList) && is_array($studentList)): ?>
																	<?php foreach($studentList as $row): ?>
																		<tr class="student-row">
																			<td class="px-2 py-1 text-dark-emphasis fw-bold">
																				<input type="hidden" name="stdid[]" value="<?= $row['stdid'] ?>">
																				<?= $row['stdname'] ?>
																			</td>
																			<td class="text-center px-2 py-1 text-dark-emphasis">
																				<div class="form-check d-flex w-100 justify-content-center">
																					<input class="form-check-input status_check" data-id="<?= $row['stdid'] ?>" type="checkbox" name="status[]" value="1" id="status_p_<?= $row['stdid'] ?>" <?= (isset($row['status']) && $row['status'] == 1) ? "checked" : "" ?>>
																					<label class="form-check-label" for="status_p_<?= $row['stdid'] ?>">
																					</label>
																				</div>
																			</td>
																			<td class="text-center px-2 py-1 text-dark-emphasis">
																				<div class="form-check d-flex w-100 justify-content-center">
																					<input class="form-check-input status_check" data-id="<?= $row['stdid'] ?>" type="checkbox" name="status[]" value="2" id="status_l_<?= $row['stdid'] ?>" <?= (isset($row['status']) && $row['status'] == 2) ? "checked" : "" ?>>
																					<label class="form-check-label" for="status_l_<?= $row['stdid'] ?>">
																					</label>
																				</div>
																			</td>
																			<td class="text-center px-2 py-1 text-dark-emphasis">
																				<div class="form-check d-flex w-100 justify-content-center">
																					<input class="form-check-input status_check" data-id="<?= $row['stdid'] ?>" type="checkbox" name="status[]" value="3" id="status_a_<?= $row['stdid'] ?>" <?= (isset($row['status']) && $row['status'] == 3) ? "checked" : "" ?>>
																					<label class="form-check-label" for="status_a_<?= $row['stdid'] ?>">
																					</label>
																				</div>
																			</td>
																			<td class="text-center px-2 py-1 text-dark-emphasis">
																				<div class="form-check d-flex w-100 justify-content-center">
																					<input class="form-check-input status_check" data-id="<?= $row['stdid'] ?>" type="checkbox" name="status[]" value="4" id="status_h_<?= $row['stdid'] ?>" <?= (isset($row['status']) && $row['status'] == 4) ? "checked" : "" ?>>
																					<label class="form-check-label" for="status_h_<?= $row['stdid'] ?>">
																					</label>
																				</div>
																			</td>
																		</tr>
																	<?php endforeach; ?>
																	<?php else: ?>
																		<tr>
																			<td colspan="5" class="px-2 py-1 text-center">No Student Listed Yet</td>
																		</tr>
																	<?php endif; ?>
																</tbody>
															</table>
														</div>
													</div>
												</div>
											</div>
											<div class="d-flex w-100 justify-content-center align-items-center">
												<div class="col-lg-4 col-md-6 col-sm-12 col-12">
													<button class="btn btn-primary rounded-pill w-80" type="submit">Save Attendance</button>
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
				checkAll_count()

				//select tag and date to url change
				$('#class_id, #class_date,#period').change(function(e){
					var class_id = $('#class_id').val()
					var class_date = $('#class_date').val()
					var period = $('#period').val()
					location.replace(`./manage_attendance.php?class_id=${class_id}&period=${period}&class_date=${class_date}`)
				})
				
				// $("#period").change(function(e){
				// 	//current Date that gives us current Time also
				// 	var dt = new Date();

				// 	//Start Time
				// 	var start = $(this).find("option:selected").attr("startval");
				// 	var startTime = getcurrenttime(start);

				// 	//end Time
				// 	var end = $(this).find("option:selected").attr("endval");
				// 	var endTime = getcurrenttime(end);

				// 	if(dt >= startTime && dt <= endTime){
				// 		console.log("hi");
				// 	}else{
				// 		console.log("hello");
				// 	}
				// });

				function getcurrenttime(e){
					var dt = new Date();
					var t =  e.split(':');
					var time = new Date(dt.getFullYear(), dt.getMonth(), dt.getDate(), parseInt(t[0]), parseInt(t[1]), parseInt(t[2]));
					return time;
				}
				
				$('.status_check').change(function(){
					var student_id = $(this)[0].dataset?.id
					var isChecked = $(this).is(":checked")
					if(isChecked === true){
						$(`.status_check[data-id='${student_id}']`).prop("checked", false)
						$(this).prop("checked", true)
					}
					checkAll_count()
				})
				
				//attendance fill
				$('.checkAll').change(function(){
					var _this = $(this)
					var isChecked = $(this).is(":checked")
					var id = $(this).attr('id')
					if(isChecked === true){
						$('.checkAll').each(function(){
							if($(this).attr('id') != id&& $(this).is(":checked") == true){
								$(this).prop("checked", false)
							}
						})
						$('.status_check').prop('checked', false)
						if(id == 'PCheckAll'){
							$('.status_check[value="1"]').prop('checked', true) 
						}else if(id == 'LCheckAll'){
							$('.status_check[value="2"]').prop('checked', true) 
						}else if(id == 'ACheckAll'){
							$('.status_check[value="3"]').prop('checked', true) 
						}else if(id == 'HCheckAll'){
							$('.status_check[value="4"]').prop('checked', true) 
						}
					}else{
						if(id == 'PCheckAll'){
							$('.status_check[value="1"]').prop('checked', false) 
						}else if(id == 'LCheckAll'){
							$('.status_check[value="2"]').prop('checked', false) 
						}else if(id == 'ACheckAll'){
							$('.status_check[value="3"]').prop('checked', false) 
						}else if(id == 'HCheckAll'){
							$('.status_check[value="4"]').prop('checked', false) 
						}
					}
				})
				
				//attendance submit
				$('#manage-attendance').submit(function(e){
					e.preventDefault()
					start_loader()
					var _this = $(this)
					$('#attendance-tbl .student-row').each(function(){
						var has_checks = $(this).find('.status_check:checked').length
						if(has_checks < 1){
							var name = $(this).find('td').first().text() || "";
								name = String(name).trim();
							console.log(name)
							alert(`${name}'s attendance is not yet marked!`);
							end_loader()
							return false;
						}
					})
					$.ajax({
						url:'attendance/ajax-api.php?action=save_attendance',
						method: 'POST',
						data: $(this).serialize(),
						dataType: 'JSON',
						error: (err) => {
							console.error(err)
							alert("An error occurred while saving the data. kindly reload this page.")
							end_loader();
						},
						success: function(resp){
							if(resp?.status == "success"){
								location.reload()
							}else if(resp?.status == "error" && resp?.msg != ""){
								var fd = $(flashdataHTML).clone()
							   fd.addClass('flashdata-danger')
							   fd.find('.flashdata-msg').html(resp.msg)
								$('#msg').html(fd)
								$('html, body').scrollTop(0)
							}else{
								alert("An error occurred while saving the data. kindly reload this page.")
							}
							end_loader();
						}
					})
				})
			})
			
			//check every student fill
			function checkAll_count(){
				var statuses = {'PCheckAll': 1, 'LCheckAll': 2, 'ACheckAll': 3, 'HCheckAll':4}
				$('.checkAll').each(function(){
					var id = $(this).attr('id')
					var checkedCount = $(`.status_check[value="${statuses[id]}"]:checked`).length
					var totalCount = $(`.status_check[value="${statuses[id]}"]`).length
					if(totalCount != checkedCount){
						$(this).prop('checked', false)
					}else{
						$(`#${id}`).prop('checked', true)
					}
				})
			}
		</script>
	</body>
</html>