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
                                if(isset($_POST["submit"])){
                                    $dep=$_POST["name"];

									$sql="select * from tbl_department where depname='{$dep}'";
									$res=$con->query($sql);
									$resdep=$res->fetch_assoc();
									
									if($resdep == null){
										$createdep="insert into tbl_department (depname) values('{$dep}')";
										if($con->query($createdep)){
											flash("add_dep","Department Added.","primary");
										}else{
											flash("add_dep","Department Add Fail!","danger");
										}
									}else{
										flash("add_dep","Department Already Exist!","danger");
									}
                                }
							?>
							<nav aria-label="breadcrumb">
								<ol class="breadcrumb">
									<li class="breadcrumb-item"><a href="index.php" class='text-decoration-none'>Home</a></li>
									<li class="breadcrumb-item active" aria-current="page">Add Department</li>
								</ol>
							</nav>
							<form method='POST'>
								<?php flash('add_dep'); ?>
								<div class='row'>
									<div class='col-md-6'>
										<div class='card bg-light'>
											<div class='card-body px-2 py-2'>
												<div class='row'>
													<div class='col-md-12 mt-3'>
														<div class='input-group-sm'>
															<label>DEPARTMENT NAME</label>
															<input type='text' class='form-control text-primary' name='name' required>
														</div>
													</div>
												</div>
												<div class='row mt-3'>
													<div class='col-md-12'>
														<button type='submit' class='btn btn-success' name='submit' onclick="return confirm('Are You Sure ?')"><i class="fa fa-plus" aria-hidden="true"></i> ADD DEPARTMENT</button>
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