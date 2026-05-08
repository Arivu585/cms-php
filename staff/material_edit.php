<?php
	include "./assets/includes/_config.php";
	include "./assets/includes/head.php";
	session_start();
	if(!isset($_SESSION["stfid"]))
	{
		header("location:login.php");
	}
?>
<?php
	$sql="select * from tbl_material mtl inner join tbl_subject sub on mtl.subjid=sub.subjid inner join tbl_class c on mtl.clsid=c.clsid inner join tbl_staff sf on mtl.stfid=sf.stfid where mtl.mtlid='{$_GET["id"]}' and mtl.stfid='{$_SESSION["stfid"]}'";
	$res=$con->query($sql);
	$m=$res->fetch_assoc();
    if($m == null){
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
								<?php include "./assets/includes/sidebar.php";?>
							</div>
						</div>
						<div class='col-md-9 mt-3'>
							<?php
								if(isset($_POST["submit"]))
								{
									$cls=$_POST["mtlcls"];
									$sub=$_POST["mtlsub"];
									$name=$_POST["mtlname"];
									$stf=$_SESSION["stfid"];
									$sql="update tbl_material set subjid='{$sub}',mtlname='{$name}',clsid='{$cls}',stfid='{$stf}',mtldate=now() where mtlid='{$_GET["id"]}'";
									if($con->query($sql))
									{
										flash("edit_mtl","MATERIAL EDITED | RELOAD ONCE","primary");
									}
									else{
										flash("edit_mtl","MATERIAL EDIT FAILED","danger");
									}
									
                                    if(isset($_FILES["mtl"])){
										$UploadFolder="./materials/";
										$Filename=basename($_FILES["mtl"]["name"]);
										$fileType=strtolower(pathinfo($_FILES["mtl"]["name"],PATHINFO_EXTENSION));
										$UploadFile=$UploadFolder.md5($Filename.rand(10000,100000)).".".$fileType;
										if($fileType == 'pdf'){
											if(move_uploaded_file($_FILES["mtl"]["tmp_name"],$UploadFile)){
												$sql="update tbl_material set mtl='{$UploadFile}' where mtlid='{$_GET["id"]}'";
												if($con->query($sql))
												{
													flash("add_mtl","MATERIAL EDITED | RELOAD ONCE","primary");
												}
												else{
													flash("add_mtl","MATERIAL EDIT FAILED","danger");
												}
											}else{
                                                flash("add_mtl","MATERIAL FOLDER NOT FOUND","danger");
                                            }	
										}else{
                                            flash("add_mtl","MATERIAL FORMAT MUST BE PDF!","danger");
                                        }
									}
								}
							?>
							<nav aria-label="breadcrumb" data-aos='fade-down' data-aos-delay='50'>
								<ol class="breadcrumb">
									<li class="breadcrumb-item"><a href="index.php" class='text-decoration-none'>Home</a></li>
									<li class="breadcrumb-item"><a href="material_view.php" class='text-decoration-none'>View Material</a></li>
									<li class="breadcrumb-item active" aria-current="page">Edit Material</li>
								</ol>
							</nav>
							<?php flash('edit_mtl'); ?>
							<form method='POST' action='' autocomplete='off' enctype="multipart/form-data">
								<div class='card bg-light' data-aos='fade-up' data-aos-delay='50'>
									<div class='card-body px-2 py-2'>
										<div class='row mt-3'>
											<div class='col-md-6' data-aos='fade' data-aos-delay='250'>
												<div class='row'>
													<div class='col-md-12'>
														<div class='input-group-sm'>
															<label>MATERIAL NAME</label>
															<input type='text' class='form-control text-primary' name='mtlname' value='<?php echo $m["mtlname"]?>' required>
														</div>
													</div>
												</div>
											</div>
											<div class='col-md-6' data-aos='fade' data-aos-delay='500'>
												<div class='row'>
													<div class='col-md-12'>
														<div class='form-group'>
															<label>SUBJECT</label>
															<select class='form-control select2' name='mtlsub' required>
																<option value=''>SELECT SUBJECT</option>
																<?php
																	$sql="select * from tbl_subject";
																	$res=$con ->query($sql);
																	if($res->num_rows>0)
																	{
																		while($sub= $res->fetch_assoc())
																		{
																			if($m["subjid"]==$sub["subjid"])
																			{
																				echo"
																					<option value='{$sub["subjid"]}' selected>{$sub["subjname"]} - {$sub["subjcode"]}</option>
																				";
																			}
																			else{
																				echo"
																					<option value='{$sub["subjid"]}' >{$sub["subjname"]} - {$sub["subjcode"]}</option>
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
											<div class='col-md-6' data-aos='fade' data-aos-delay='750'>
												<div class='row'>
													<div class='col-md-12'>
														<div class='form-group'>
															<label>CLASS</label>
															<select class='form-control select2' name='mtlcls' required>
																<option value=''>SELECT CLASS</option>
																<?php
																	$sql="select * from tbl_class c inner join tbl_department d on c.depid=d.depid order by c.clsname asc";
																	$res=$con ->query($sql);
																	if($res->num_rows>0)
																	{
																		while($cls= $res->fetch_assoc())
																		{
																			if($m["clsid"]==$cls["clsid"]){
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
														<div class='input-group-sm'>
															<label>MATERIAL</label>
															<input type='file' class='form-control text-primary' name='mtl'>
														</div>
													</div>
												</div>
											</div>
										</div>
										<div class='row mt-3' data-aos='fade' data-aos-delay='1250'>
											<div class='col-md-12'>
												<input type='submit' id='file-upload' onclick="return confirm('Are You Sure ?')" class='btn btn-success submit' name='submit' value='EDIT MATERIAL'>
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