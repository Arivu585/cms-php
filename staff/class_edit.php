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
	$sql="select * from tbl_class where clsid='{$_GET["id"]}'";
	$res=$con->query($sql);
	$cls=$res->fetch_assoc();
    if($cls == null){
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

                                    //class data
                                    $sql="select * from tbl_class where clsname='{$clsname}' and depid='{$dep}' ";
                                    $res=$con->query($sql);
                                    $rescode=$res->fetch_assoc();
                                    //class count
                                    $sql="select * from tbl_class where clsname='{$clsname}' and depid='{$dep}' ";
                                    $res=$con->query($sql);
                                    $rescount=$res->fetch_all();
                                    
                                    if(count($rescount) <= 1){
                                        if( count($rescount) == 1 && $rescode["clsid"] == $_GET["id"]){
                                            $sql="update tbl_class set depid='{$dep}',clsname='{$clsname}' where clsid='{$_GET["id"]}' ";
                                            if($con->query($sql)){
                                                flash("edit_cls","CLASS EDITED | RELOAD ONCE","primary");
                                            }else{
                                                flash("edit_cls","CLASS EDIT Fail!","danger");
                                            }
                                        }else if(count($rescount) == 0){
                                            $sql="update tbl_class set depid='{$dep}',clsname='{$clsname}' where clsid='{$_GET["id"]}' ";
                                            if($con->query($sql)){
                                                flash("edit_cls","CLASS EDITED | RELOAD ONCE","primary");
                                            }else{
                                                flash("edit_cls","CLASS EDIT Fail!","danger");
                                            }
                                        }else{
                                            flash("edit_cls","Subject Code Already Exist!","danger");
                                        }
                                    }else{
                                        flash("edit_cls","Subject Code Exist Multi Times!","danger");
                                    }
								}
							?>
							<nav aria-label="breadcrumb">
								<ol class="breadcrumb">
									<li class="breadcrumb-item"><a href="index.php" class='text-decoration-none'>Home</a></li>
									<li class="breadcrumb-item"><a href="class_view.php" class='text-decoration-none'>View Class</a></li>
									<li class="breadcrumb-item active" aria-current="page">Edit Class</li>
								</ol>
							</nav>
							<form method='POST' autocomplete='off'>
								<?php flash('edit_cls'); ?>
								<div class='row'>
									<div class='col-md-12'>
										<div class='card bg-light'>
											<div class='card-body px-2 py-2'>
												<div class='row'>
													<div class='col-md-6 mt-3'>
                                                    <div class='input-group-sm'>
															<label>DEPARTMENT</label>
															<select class='form-control text-primary' name='dep' required>
                                                                <option value="" disabled>SELECT ONE</option>
                                                                <?php
																	$sql="select * from tbl_department";
																	$res=$con ->query($sql);
																	if($res->num_rows>0)
																	{
																		while($dep= $res->fetch_assoc())
																		{
                                                                            if($dep["depid"] == $cls["depid"]){
                                                                                echo"
                                                                                    <option value='{$dep["depid"]}' selected>{$dep["depname"]}</option>
                                                                                ";
                                                                            }else{
                                                                                echo"
                                                                                    <option value='{$dep["depid"]}'>{$dep["depname"]}</option>
                                                                                ";
                                                                            }
																		}
																		
																	}
																?>
                                                            </select>
														</div>
													</div>
                                                    <div class='col-md-6 mt-3'>
														<div class='input-group-sm'>
															<label>CLASS NAME</label>
															<input type='text' class='form-control text-primary' name='clsname' value='<?php echo $cls['clsname'] ?>' required>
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