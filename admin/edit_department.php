<?php
	include"./assets/includes/_config.php";
	include"./assets/includes/head.php";
	session_start();
	if(!isset($_SESSION["aid"]))
	{
		header("location:login.php");
	}
?>
<?php
	$sql="select * from tbl_department where depid='{$_GET["id"]}'";
	$res=$con->query($sql);
	$dep=$res->fetch_assoc();
    if($dep == null){
        header("location: error.php");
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
                                    $depname = $_POST['name'];
                                    $sql="update tbl_department set depname='{$depname}'where depid='{$_GET["id"]}' ";
                                    if($con->query($sql)){
                                        flash("edit_dep","DEPARTMENT EDITED | RELOAD ONCE","primary");
                                    }else{
                                        flash("edit_dep","DEPARTMENT EDIT Fail!","danger");
                                    }
								}
							?>
							<nav aria-label="breadcrumb">
								<ol class="breadcrumb">
									<li class="breadcrumb-item"><a href="index.php" class='text-decoration-none'>Home</a></li>
									<li class="breadcrumb-item"><a href="view_department.php" class='text-decoration-none'>View Departments</a></li>
									<li class="breadcrumb-item active" aria-current="page">Edit Department</li>
								</ol>
							</nav>
							<form method='POST' autocomplete='off'>
								<?php flash('edit_dep'); ?>
								<div class='row'>
									<div class='col-md-6'>
										<div class='card bg-light'>
											<div class='card-body px-2 py-2'>
												<div class='row'>
													<div class='col-md-12 mt-3'>
														<div class='input-group-sm'>
															<label>DEPARTMENT NAME</label>
															<input type='text' class='form-control text-primary' name='name' value='<?php echo $dep["depname"]; ?>' required>
														</div>
													</div>
												</div>
												<div class='row mt-3'>
													<div class='col-md-12'>
														<button type='submit' class='btn btn-success' name='submit' onclick="return confirm('Are You Sure ?')">
                                                            <i class="fa fa-pencil" aria-hidden="true"></i> EDIT DEPARTMENT
                                                        </button>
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