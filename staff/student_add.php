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

									$fileName = $_FILES['std_file']['name'];
                                    $file_ext = pathinfo($fileName, PATHINFO_EXTENSION);
                                    $allowed_ext = ['xls','csv','xlsx'];

                                    if(in_array($file_ext, $allowed_ext)){
                                        $inputFileNamePath = $_FILES['std_file']['tmp_name'];
                                        $spreadsheet = \PhpOffice\PhpSpreadsheet\IOFactory::load($inputFileNamePath);
                                        $data = $spreadsheet->getActiveSheet()->toArray();

                                        $count = "0";
                                        $createStdCount = "0";
										$createClsCount="0";
										$stdexist=0;
										$nodepexist=0;
										// $stdxls=0;
                                        foreach($data as $row){
                                            if($count > 0){
                                                $stdname = $row['0'];
                                                $stdreg = $row['1'];
                                                $stdpass = $row['2'];
                                                $stdcls = $row['3'];
                                                $stddep = $row['4'];
                                                
                                                if($stdname != null and $stdreg != null and $stdpass != null and $stdcls != null and $stddep != null){
													$sql = "select * from tbl_student where stdreg='{$stdreg}'";
													$res=$con->query($sql);
													$std=$res->fetch_assoc();
													if($std == null){
														$sql = "select * from tbl_department where depname='{$stddep}'";
														$res=$con->query($sql);
														$dep=$res->fetch_assoc();
                                                        if($dep != null){
                                                            $sql = "select * from tbl_class where clsname='{$stdcls}' and depid='{$dep["depid"]}'";
                                                            $res=$con->query($sql);
                                                            $cls=$res->fetch_assoc();

                                                            if($cls != null){
                                                                $clsid=$cls["clsid"];
                                                                $depid=$cls["depid"];
                                                                $studentQuery = "insert into tbl_student (stdname,stdreg,stdpass,stdcls,stddep,stfid) values ('{$stdname}','{$stdreg}','{$stdpass}','{$clsid}','{$depid}','{$_SESSION["stfid"]}')";
                                                                if($con->query($studentQuery)){
                                                                    $msg = true;
                                                                    $createStdCount=$createStdCount+1;
                                                                }
                                                            }else{
                                                                $createCls="insert into tbl_class (clsname, depid,stfid) values('{$stdcls}','{$dep["depid"]}','{$_SESSION["stfid"]}')";
                                                                if($con->query($createCls)){
                                                                    $createClsCount=$createClsCount+1;

                                                                    $sql = "select * from tbl_class where clsname='{$stdcls}'";
                                                                    $res=$con->query($sql);
                                                                    $ncls=$res->fetch_assoc();
                                                                    
                                                                    if($ncls != null){
                                                                        $nclsid=$ncls["clsid"];
                                                                        $ndepid=$ncls["depid"];
                                                                        $studentQuery = "insert into tbl_student (stdname,stdreg,stdpass,stdcls,stddep,stfid) values ('{$stdname}','{$stdreg}','{$stdpass}','{$nclsid}','{$ndepid}','{$_SESSION["stfid"]}')";
                                                                        if($con->query($studentQuery)){
                                                                            $msg = true;
                                                                            $createStdCount=$createStdCount+1;
                                                                        }
                                                                    }
                                                                }
                                                            }
                                                        }else{
                                                            $msg = true;
														    $nodepexist=$nodepexist+1;
                                                        }
													}else{
														$msg = true;
														$stdexist=$stdexist+1;
													}
												}
                                                // else{
                                                //     $msg = true;
												// 	$stdxls=$stdxls+1;
                                                // }
                                            }else{
                                                $count = "1";
                                            }
                                        }

                                        if(isset($msg)){
                                            flash("add_std","{$createStdCount} Students Successfully Added. {$createClsCount} Class Newly Added. {$stdexist} Students Already Exist! {$nodepexist} Students Add Fails, Department Not Exist !","primary");
                                        }
                                        else{
                                            flash("add_std","Import Failed!","danger");
                                        }
                                    }else{
                                        flash("add_std","Invalid File. ","danger");
                                    }
								}
							?>
							<nav aria-label="breadcrumb" data-aos="fade-down" data-aos-delay="50">
								<ol class="breadcrumb">
									<li class="breadcrumb-item"><a href="index.php" class='text-decoration-none'>Home</a></li>
									<li class="breadcrumb-item active" aria-current="page">Add Students</li>
								</ol>
							</nav>
                            <div class="alert alert-primary d-flex align-items-center" role="alert">
                                <i class="fa fa-info-circle fs-2"></i>&nbsp;
                                <div> Check Once the Column Order before add the file : a) Student Name, b) Student Register Number, c) Student Password, d) Student Class, e) Student Department. Row of 1 would not be insert. </div>
                            </div>
							<form method='POST' enctype="multipart/form-data">
								<?php flash('add_std'); ?>
								<div class='row'>
									<div class='col-md-6'>
										<div class='card bg-light'>
											<div class='card-body px-2 py-2'>
												<div class='row'>
													<div class='col-md-12 mt-3'>
														<div class='input-group-sm'>
															<label>ADD FILE</label>
															<input type='file' class='form-control text-primary' name='std_file' required>
														</div>
													</div>
												</div>
												<div class='row mt-3'>
													<div class='col-md-12'>
														<button type='submit' class='btn btn-success' name='submit' onclick="return confirm('Are You Sure ?')"><i class="fa fa-plus" aria-hidden="true"></i> ADD STUDENTS</button>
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