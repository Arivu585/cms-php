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
                                if(isset($_POST["submit"])){
                                    $dep=$_POST["dep"];
                                    $clsname=$_POST["clsname"];

									$sql="select * from tbl_class where clsname='{$clsname}' and depid='{$dep}' ";
									$res=$con->query($sql);
									$rescls=$res->fetch_assoc();
									
									if($rescls == null){
										$sql="insert into tbl_class (clsname,depid,stfid) values('{$clsname}','{$dep}','{$_SESSION["stfid"]}')";
										if($con->query($sql)){
											flash("add_cls","Class Added.","primary");
										}else{
											flash("add_cls","Class Add Fail!","danger");
										}
									}else{
										flash("add_cls","Class Already Exist!","danger");
									}
                                }
							?>
							<nav aria-label="breadcrumb">
								<ol class="breadcrumb">
									<li class="breadcrumb-item"><a href="index.php" class='text-decoration-none'>Home</a></li>
									<li class="breadcrumb-item active" aria-current="page">Add Class</li>
								</ol>
							</nav>
							<form method='POST'>
								<?php flash('add_cls'); ?>
								<div class='row'>
									<div class='col-md-12'>
										<div class='card bg-light'>
											<div class='card-body px-2 py-2'>
												<div class='row'>
													<div class='col-md-6 mt-3'>
														<div class='input-group-sm'>
															<label>DEPARTMENT</label>
															<select class='form-control text-primary' name='dep' required>
                                                                <option value="" disabled selected>SELECT ONE</option>
                                                                <?php
																	$sql="select * from tbl_department";
																	$res=$con ->query($sql);
																	if($res->num_rows>0)
																	{
																		while($dep= $res->fetch_assoc())
																		{
                                                                            echo"
                                                                                <option value='{$dep["depid"]}'>{$dep["depname"]}</option>
                                                                            ";
																		}
																	}
																?>
                                                            </select>
														</div>
													</div>
													<div class='col-md-6 mt-3'>
														<div class='input-group-sm'>
															<label>CLASS NAME</label>
															<input type='text' class='form-control text-primary' name='clsname' required>
														</div>
													</div>
												</div>
												<div class='row mt-3'>
													<div class='col-md-12'>
														<button type='submit' class='btn btn-success' name='submit' onclick="return confirm('Are You Sure ?')"><i class="fa fa-plus" aria-hidden="true"></i> ADD CLASS</button>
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