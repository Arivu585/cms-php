<?php
	include"./assets/includes/_config.php";
	include"./assets/includes/head.php";
	session_start();
	if(!isset($_SESSION["stfid"]))
	{
		header("location:login.php");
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
						<div class='col-md-3 col-sm-6'>
							<div class='row'>
								<?php include"./assets/includes/sidebar.php";?>
							</div>
						</div>
						<div class='col-md-9 mt-3'>
							<?php
                                $d=strtotime("tomorrow");
                                $tomorrow= date("Y-m-d",$d);

								if(isset($_POST["submit"]))
								{
                                    $title=$_POST["title"];
									$descp=$_POST["descp"];
									$cls=$_POST["clsid"];
									$subj=$_POST["subjid"];
									$stf=$_SESSION["stfid"];
									$aedate=$_POST["aedate"];
									
									$sql="insert into tbl_assignment (title,descp,clsid,subjid,stfid,agdate,aedate) values ('{$title}','{$descp}','{$cls}','{$subj}','{$stf}',now(),'{$aedate}')";
									if($con->query($sql))
									{
										flash("add_asg","ASSIGNMENT ADDED","primary");
									}
									else{
										flash("add_asg","ASSIGNMENT ADD FAILED","danger");
									}
								}
							?>
							<nav aria-label="breadcrumb" data-aos='fade-down' data-aos-delay='50'>
								<ol class="breadcrumb">
									<li class="breadcrumb-item"><a href="index.php" class='text-decoration-none'>Home</a></li>
									<li class="breadcrumb-item active" aria-current="page">Add Assignment</li>
								</ol>
							</nav>
							<?php flash('add_asg'); ?>
							<form method='POST' action='' autocomplete='off'>
								<div class='card bg-light' data-aos='fade-up' data-aos-delay='50'>
									<div class='card-body px-2 py-2'>
										<div class='row mt-3'>
											<div class='col-md-6' data-aos='fade' data-aos-delay='250'>
												<div class='row'>
													<div class='col-md-12'>
														<div class='input-group-sm'>
															<label>TITLE</label>
															<input type='text' class='form-control text-primary' name='title' required>
														</div>
													</div>
												</div>
											</div>
											<div class='col-md-6' data-aos='fade' data-aos-delay='500'>
												<div class='row'>
													<div class='col-md-12'>
														<div class='input-group-sm'>
															<label>DESCRIPTION</label>
															<textarea class='form-control text-primary' name='descp' rows='1' required></textarea>
														</div>
													</div>
												</div>
											</div>
										</div>
										<div class='row mt-3'>
											<div class='col-md-6' data-aos='fade' data-aos-delay='750'>
												<div class='row'>
													<div class='col-md-12'>
														<div class='form-group'>
															<label>CLASS</label>
															<select class='form-control select2' name='clsid' required>
																<option value='' disabled selected>SELECT CLASS</option>
																<?php
																	$sql="select * from tbl_class order by clsname asc";
																	$res=$con ->query($sql);
																	if($res->num_rows>0)
																	{
																		while($cls= $res->fetch_assoc())
																		{
																			echo"
																				<option value='{$cls["clsid"]}' >{$cls["clsname"]}</option>
																			";
																		}
																	}
																?>
															</select>
														</div>
													</div>
												</div>
											</div>
											<div class='col-md-6' data-aos='fade' data-aos-delay='1000'>
												<div class='row'>
													<div class='col-md-12'>
														<div class='form-group'>
															<label>SUBJECT</label>
															<select class='form-control select2' name='subjid' required>
																<option value='' disabled selected>SELECT SUBJECT</option>
																<?php
																	$sql="select * from tbl_subject order by subjcode";
																	$res=$con ->query($sql);
																	if($res->num_rows>0)
																	{
																		while($sub= $res->fetch_assoc())
																		{
																			echo"
																				<option value='{$sub["subjid"]}' >{$sub["subjname"]} ({$sub["subjcode"]})</option>
																			";
																		}
																	}
																?>
															</select>
														</div>
													</div>
												</div>
											</div>
										</div>
                                        <div class='row mt-3'>
											<div class='col-md-6' data-aos='fade' data-aos-delay='250'>
												<div class='row'>
													<div class='col-md-12'>
														<div class='input-group-sm'>
															<label>EXPIRY DATE AND TIME</label>
															<input type='date' class='form-control text-primary' min="<?php echo $tomorrow; ?>" name='aedate' required>
														</div>
													</div>
												</div>
											</div>
										</div>
										<div class='row mt-3' data-aos='fade' data-aos-delay='1250'>
											<div class='col-md-12'>
												<input type='submit' class='btn btn-success' name='submit' value='ADD ASSIGNMENT'>
											</div>
										</div>
									</div>
								</div>
							</form>
						</div>
					</div>
				</div>
			</div>
		</div>
		<?php include "./assets/includes/foot.php"; ?>
		<!-- <script>
			$(document).ready(function()
			{
				$('.select2').select2();
			});
		</script> -->
	</body>
</html>