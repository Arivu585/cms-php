<?php
	include"./assets/includes/_config.php";
	include"./assets/includes/head.php";
	session_start();
	if(!isset($_SESSION["aid"]))
	{
		header("location:login.php");
	}
?>
<html>
	<head>
		<title>ADMIN</title>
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
							<?php
                                require './assets/vendor/autoload.php';
                                use PhpOffice\PhpSpreadsheet\Spreadsheet;
                                use PhpOffice\PhpSpreadsheet\Writer\Xlsx;

								if(isset($_POST["submit"])){

									$fileName = $_FILES['stf_file']['name'];
                                    $file_ext = pathinfo($fileName, PATHINFO_EXTENSION);
                                    $allowed_ext = ['xls','csv','xlsx'];

                                    if(in_array($file_ext, $allowed_ext)){
                                        $inputFileNamePath = $_FILES['stf_file']['tmp_name'];
                                        $spreadsheet = \PhpOffice\PhpSpreadsheet\IOFactory::load($inputFileNamePath);
                                        $data = $spreadsheet->getActiveSheet()->toArray();

                                        $count = "0";
                                        $totalstf = "0";
										$createdepCount="0";
										$exist=0;
                                        foreach($data as $row){
                                            if($count > 0){
                                                $stfname = $row['0'];
                                                $stfreg = $row['1'];
                                                $stfpass = $row['2'];
                                                $stfdep = $row['3'];
                                                
                                                if($stfname != null && $stfreg != null && $stfpass != null && $stfdep != null){
													$sql = "select * from tbl_staff where stfreg='{$stfreg}'";
													$res=$con->query($sql);
													$stf=$res->fetch_assoc();
													if($stf == null){
														$sql = "select * from tbl_department where depname='{$stfdep}'";
														$res=$con->query($sql);
														$dep=$res->fetch_assoc();
														if($dep != null){
															$depid=$dep["depid"];
															$staffQuery = "insert into tbl_staff (stfname,stfreg,stfpass,stfdep) values ('{$stfname}','{$stfreg}','{$stfpass}','{$depid}')";
															if($con->query($staffQuery)){
																$msg = true;
																$totalstf=$totalstf+1;
															}
														}else{
															$createdepCount=$createdepCount+1;
															$createdep="insert into tbl_department (depname) values('{$stfdep}')";
															if($con->query($createdep)){
																$sql = "select * from tbl_department where depname='{$stfdep}'";
																$res=$con->query($sql);
																$ndep=$res->fetch_assoc();
																if($ndep != null){
																	$ndepid=$ndep["depid"];
																	$staffQuery = "insert into tbl_staff (stfname,stfreg,stfpass,stfdep) values ('{$stfname}','{$stfreg}','{$stfpass}','{$ndepid}')";
																	if($con->query($staffQuery)){
																		$msg = true;
																		$totalstf=$totalstf+1;
																	}
																}
																
															}
														}	
													}else{
														$msg = true;
														$exist=$exist+1;
													}
                                                }
                                            }else{
                                                $count = "1";
                                            }
                                        }

                                        if(isset($msg)){
                                            flash("add_stf","{$totalstf} Staffs Successfully Added. {$createdepCount} Departments Newly Added. {$exist} Staffs Already Exist!","primary");
                                        }
                                        else{
                                            flash("add_stf","Import Failed!","danger");
                                        }
                                    }else{
                                        flash("add_stf","Invalid File. ","danger");
                                    }
								}
							?>
							<nav aria-label="breadcrumb" data-aos="fade-down" data-aos-delay="50">
								<ol class="breadcrumb">
									<li class="breadcrumb-item"><a href="index.php" class='text-decoration-none'>Home</a></li>
									<li class="breadcrumb-item active" aria-current="page">Add Staffs</li>
								</ol>
							</nav>
                            <div class="alert alert-primary d-flex align-items-center" role="alert">
                                <i class="fa fa-info-circle fs-2"></i>&nbsp;
                                <div> Check Once the Column Order before add the file : a) Staff Name, b) Staff Register Number, c) Staff Password, d) Department. Row of 1 would not be insert. </div>
                            </div>
							<form method='POST' enctype="multipart/form-data">
								<?php flash('add_stf'); ?>
								<div class='row'>
									<div class='col-md-6'>
										<div class='card bg-light'>
											<div class='card-body px-2 py-2'>
												<div class='row'>
													<div class='col-md-12 mt-3'>
														<div class='input-group-sm'>
															<label>ADD FILE</label>
															<input type='file' class='form-control text-primary' name='stf_file' required>
														</div>
													</div>
												</div>
												<div class='row mt-3'>
													<div class='col-md-12'>
														<button type='submit' class='btn btn-success' name='submit' onclick="return confirm('Are You Sure ?')"><i class="fa fa-plus" aria-hidden="true"></i> ADD STAFFS</button>
													</div>
												</div>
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
	</body>
</html>