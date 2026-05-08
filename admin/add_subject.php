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
                                if(isset($_POST["submitOne"])){
                                    $name=strtoupper($_POST["subjname"]);
                                    $code=strtoupper($_POST["subjcode"]);
                                    $sql="select * from tbl_subject where subjcode='{$code}'";
                                    $res=$con->query($sql);
                                    $rescode=$res->fetch_assoc();
                                    if($rescode == null){
                                        $sql="insert into tbl_subject (subjname,subjcode) values('{$name}','{$code}')";
                                        if($con->query($sql)){
                                            flash("add_subj","Subject Added.","primary");
                                        }else{
                                            flash("add_subj","Subject Add Fail!","danger");
                                        }
                                    }else{
                                        flash("add_subj","Subject Code Already Exist!","danger");
                                    }
                                }
							?>
							<nav aria-label="breadcrumb">
								<ol class="breadcrumb">
									<li class="breadcrumb-item"><a href="index.php" class='text-decoration-none'>Home</a></li>
									<li class="breadcrumb-item active" aria-current="page">Add Subject</li>
								</ol>
							</nav>
							<form method='POST' autocomplete='off'>
								<?php flash('add_subj'); ?>
								<div class='row'>
									<div class='col-md-12'>
										<div class='card bg-light'>
											<div class='card-body px-2 py-2'>
												<div class='row'>
													<div class='col-md-6 mt-3'>
                                                        <label>SUBJECT NAME</label>
														<div class='input-group-sm'>
															<input type='text' class='form-control text-primary' name='subjname' required>
														</div>
													</div>
													<div class='col-md-6 mt-3'>
                                                        <label>SUBJECT CODE</label>
														<div class='input-group-sm'>
															<input type='text' class='form-control text-primary' name='subjcode' required>
														</div>
													</div>
												</div>
												<div class='row mt-3'>
													<div class='col-md-12'>
														<button type='submit' class='btn btn-success' name='submitOne' onclick="return confirm('Are You Sure ?')"><i class="fa fa-plus" aria-hidden="true"></i> ADD SUBJECT</button>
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