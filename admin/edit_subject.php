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
	$sql="select * from tbl_subject where subjid='{$_GET["id"]}'";
	$res=$con->query($sql);
	$subj=$res->fetch_assoc();
    if($subj == null){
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
                                    $name=strtoupper($_POST["subjname"]);
                                    $code=strtoupper($_POST["subjcode"]);

                                    //subject all
                                    $sql="select * from tbl_subject where subjcode='{$code}'";
                                    $res=$con->query($sql);
                                    $rescode=$res->fetch_assoc();
                                    //count
                                    $sql="select * from tbl_subject where subjcode='{$code}'";
                                    $res=$con->query($sql);
                                    $rescount=$res->fetch_all();
                                    
                                    if(count($rescount) <= 1){
                                        if( count($rescount) == 1 && $rescode["subjid"] == $_GET["id"]){
                                            $sql="update tbl_subject set subjname='{$name}',subjcode='{$code}' where subjid='{$_GET["id"]}' ";
                                            if($con->query($sql)){
                                                flash("edit_subj","SUBJECT EDITED | RELOAD ONCE","primary");
                                            }else{
                                                flash("edit_subj","SUBJECT EDIT Fail!","danger");
                                            }
                                        }else if(count($rescount) == 0){
                                            $sql="update tbl_subject set subjname='{$name}',subjcode='{$code}' where subjid='{$_GET["id"]}' ";
                                            if($con->query($sql)){
                                                flash("edit_subj","SUBJECT EDITED | RELOAD ONCE","primary");
                                            }else{
                                                flash("edit_subj","SUBJECT EDIT Fail!","danger");
                                            }
                                        }else{
                                            flash("edit_subj","Subject Code Already Exist!","danger");
                                        }
                                    }else{
                                        flash("edit_subj","Subject Code Exist Multi Times!","danger");
                                    }
								}
							?>
							<nav aria-label="breadcrumb">
								<ol class="breadcrumb">
									<li class="breadcrumb-item"><a href="index.php" class='text-decoration-none'>Home</a></li>
									<li class="breadcrumb-item"><a href="view_subject.php" class='text-decoration-none'>View Subjects</a></li>
									<li class="breadcrumb-item active" aria-current="page">Edit Subject</li>
								</ol>
							</nav>
							<form method='POST' autocomplete='off'>
								<?php flash('edit_subj'); ?>
								<div class='row'>
									<div class='col-md-12'>
										<div class='card bg-light'>
											<div class='card-body px-2 py-2'>
												<div class='row'>
													<div class='col-md-6 mt-3'>
                                                        <label>SUBJECT NAME</label>
														<div class='input-group-sm'>
															<input type='text' class='form-control text-primary' name='subjname' value='<?php echo $subj['subjname'] ?>' required>
														</div>
													</div>
													<div class='col-md-6 mt-3'>
                                                        <label>SUBJECT CODE</label>
														<div class='input-group-sm'>
															<input type='text' class='form-control text-primary' name='subjcode' value='<?php echo $subj['subjcode'] ?>' required>
														</div>
													</div>
												</div>
												<div class='row mt-3'>
													<div class='col-md-12'>
														<button type='submit' class='btn btn-success' name='submit' onclick="return confirm('Are You Sure ?')"><i class="fa fa-plus" aria-hidden="true"></i> EDIT SUBJECT</button>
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