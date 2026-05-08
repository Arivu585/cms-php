<?php
	include"./assets/includes/_config.php";
	include"./assets/includes/head.php";
	session_start();
	if(!isset($_SESSION["stfid"]))
	{
		header("location:login.php");
	}
?>
<?php
	$sql="select * from tbl_assignment where asgid='{$_GET["id"]}' and stfid='{$_SESSION["stfid"]}' ";
	$res=$con->query($sql);
	$asg=$res->fetch_assoc();
    if($asg == null){
        header("location: error.php");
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
                                // $stringRepresentation = json_encode($asg);
								// echo $stringRepresentation;
                                // $d=strtotime("tomorrow");
                                $day=60*60*24;
                                $tomorrow= date("Y-m-d",strtotime($asg["agdate"])+$day);

								if(isset($_POST["submit"]))
								{
									$title=$_POST["title"];
									$descp=$_POST["descp"];
									$cls=$_POST["clsid"];
									$subj=$_POST["subjid"];
									$stf=$_SESSION["stfid"];
									$aedate=$_POST["aedate"];
									
									$sql="update tbl_assignment set title='{$title}',descp='{$descp}',clsid='{$cls}',subjid='{$subj}',stfid='{$stf}',aedate='{$aedate}' where asgid='{$_GET["id"]}'";
									if($con->query($sql))
									{
										flash("edit_asg","ASSIGNMENT EDITED | RELOAD ONCE","primary");
									}
									else{
										flash("edit_asg","ASSIGNMENT EDIT FAILED","danger");
									}
								}
							?>
							<nav aria-label="breadcrumb" data-aos='fade-down' data-aos-delay='50'>
								<ol class="breadcrumb">
									<li class="breadcrumb-item"><a href="index.php" class='text-decoration-none'>Home</a></li>
									<li class="breadcrumb-item"><a href="assignment_view.php" class='text-decoration-none'>View Assignment</a></li>
									<li class="breadcrumb-item active" aria-current="page">Edit Assignment</li>
								</ol>
							</nav>
							<?php flash('edit_asg'); ?>
							<form method='POST' action='' autocomplete='off'>
								<div class='card bg-light' data-aos='fade-up' data-aos-delay='50'>
									<div class='card-body px-2 py-2'>
										<div class='row mt-3'>
											<div class='col-md-6' data-aos='fade' data-aos-delay='250'>
												<div class='row'>
													<div class='col-md-12'>
														<div class='input-group-sm'>
															<label>ASSIGNMENT TITLE</label>
															<input type='text' class='form-control text-primary' name='title' value='<?php echo $asg["title"];?>' required>
														</div>
													</div>
												</div>
											</div>
											<div class='col-md-6' data-aos='fade' data-aos-delay='500'>
												<div class='row'>
													<div class='col-md-12'>
														<div class='input-group-sm'>
															<label>DESCRIPTION</label>
															<textarea class='form-control text-primary' name='descp' required><?php echo $asg["descp"]?></textarea>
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
																<option value=''>SELECT CLASS</option>
																<?php
																	$sql="select * from tbl_class";
																	$res=$con ->query($sql);
																	if($res->num_rows>0)
																	{
																		while($cls= $res->fetch_assoc())
																		{
																			if($asg["clsid"]==$cls["clsid"]){
																				echo"
																					<option value='{$cls["clsid"]}' selected>{$cls["clsname"]}</option>
																				";
																			}
																			else{
																				echo"
																					<option value='{$cls["clsid"]}' >{$cls["clsname"]}</option>
																				";
																			}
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
																<option value=''>SELECT SUBJECT</option>
																<?php
																	$sql="select * from tbl_subject";
																	$res=$con ->query($sql);
																	if($res->num_rows>0)
																	{
																		while($sub= $res->fetch_assoc())
																		{
																			if($asg["subjid"]==$sub["subjid"])
																			{
																				echo"
																					<option value='{$sub["subjid"]}' selected>{$sub["subjname"]} ({$sub["subjcode"]})</option>
																				";
																			}
																			else{
																				echo"
																					<option value='{$sub["subjid"]}' >{$sub["subjname"]} ({$sub["subjcode"]})</option>
																				";
																			}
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
															<input type='date' class='form-control text-primary' min="<?php echo $tomorrow; ?>" name='aedate' value='<?php echo $asg["aedate"];?>' required>
														</div>
													</div>
												</div>
											</div>
										</div>
										<div class='row mt-3' data-aos='fade' data-aos-delay='1250'>
											<div class='col-md-12'>
												<input type='submit' class='btn btn-success' name='submit' value='EDIT ASSIGNMENT'>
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