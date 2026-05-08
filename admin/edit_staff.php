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
	$sql="select * from tbl_staff where stfid='{$_GET["id"]}'";
	$res=$con->query($sql);
	$stf=$res->fetch_assoc();
    if($stf == null){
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
                                    $stfname = $_POST['name'];
                                    $stfreg = $_POST['reg'];
                                    $stfpass = $_POST['pass'];
                                    $stfdep = $_POST['dep'];
                                    $sql="update tbl_staff set stfname='{$stfname}', stfreg='{$stfreg}', stfpass='{$stfpass}', stfdep='{$stfdep}' where stfid='{$_GET["id"]}' ";
                                    if($con->query($sql)){
                                        flash("edit_stf","STAFF EDITED | RELOAD ONCE","primary");
                                    }else{
                                        flash("edit_stf","STAFF EDIT Fail!","danger");
                                    }
								}
							?>
							<nav aria-label="breadcrumb">
								<ol class="breadcrumb">
									<li class="breadcrumb-item"><a href="index.php" class='text-decoration-none'>Home</a></li>
									<li class="breadcrumb-item"><a href="view_staff.php" class='text-decoration-none'>View Staffs</a></li>
									<li class="breadcrumb-item active" aria-current="page">Edit Staff</li>
								</ol>
							</nav>
							<form method='POST'>
								<?php flash('edit_stf'); ?>
								<div class='row'>
									<div class='col-md-12'>
										<div class='card bg-light'>
											<div class='card-body px-2 py-2'>
												<div class='row'>
													<div class='col-md-6 mt-3'>
														<div class='input-group-sm'>
															<label>STAFF NAME</label>
															<input type='text' class='form-control text-primary' name='name' value='<?php echo $stf["stfname"]; ?>' required>
														</div>
													</div>
													<div class='col-md-6 mt-3'>
														<div class='input-group-sm'>
															<label>STAFF REGISTER NUMBER</label>
															<input type='text' class='form-control text-primary' name='reg' value='<?php echo $stf["stfreg"]; ?>' required>
														</div>
													</div>
												</div>
												<div class='row'>
													<div class='col-md-6 mt-3'>
                                                        <label>STAFF PASSWORD</label>
														<div class='input-group'>
															<input type='password' class='form-control text-primary' id='stfpass' name='pass' value='<?php echo $stf["stfpass"]; ?>' required  aria-describedby="checkpass">
                                                            <button class="btn btn-sm btn-outline-secondary" type="button" id="checkpass">SHOW</button>
														</div>
													</div>
													<div class='col-md-6 mt-3'>
														<div class='input-group-sm'>
															<label>STAFF DEPARTMENT</label>
															<select class='form-control text-primary' name='dep' required>
                                                                <option value='' disabled>SELECT ONE</option>
                                                                <?php
																	$sql="select * from tbl_department";
																	$res=$con ->query($sql);
																	if($res->num_rows>0)
																	{
																		while($dep= $res->fetch_assoc())
																		{
																			if($dep["depid"] == $stf["stfdep"])
																			{
																				echo"
																					<option value='{$dep["depid"]}' selected>{$dep["depname"]}</option>
																				";
																			}
																			else
																			{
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
												</div>
												<div class='row mt-3'>
													<div class='col-md-12'>
														<button type='submit' class='btn btn-success' name='submit' onclick="return confirm('Are You Sure ?')"><i class="fa fa-pencil" aria-hidden="true"></i> EDIT STAFF</button>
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
        <script>
			$(document).ready(function()
			{
				$("#checkpass").click(function()
				{
					var a=$("#stfpass").attr("type");
					if(a=='password')
					{
						$("#stfpass").attr("type","text");
						$(this).html("HIDE");
					}
					else{
						$("#stfpass").attr("type","password");
						$(this).html("SHOW");
					}
				});
			});
		</script>
		
	</body>
</html>