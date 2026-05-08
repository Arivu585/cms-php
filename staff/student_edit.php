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
	$sql="select * from tbl_student where stdid='{$_GET["id"]}'";
	$res=$con->query($sql);
	$std=$res->fetch_assoc();
    if($std == null){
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
                                    $stdname = $_POST['name'];
                                    $stdreg = $_POST['reg'];
                                    $stdpass = $_POST['pass'];
                                    $stdcls = $_POST['cls'];

                                    $sql="select * from tbl_class where clsid='{$stdcls}'";
                                    $res=$con->query($sql);
                                    $row=$res->fetch_assoc();

                                    $sql="update tbl_student set stdname='{$stdname}', stdreg='{$stdreg}', stdpass='{$stdpass}', stdcls='{$stdcls}', stddep='{$row["depid"]}' where stdid='{$_GET["id"]}' ";
                                    if($con->query($sql)){
                                        flash("edit_stf","STUDENT EDITED | RELOAD ONCE","primary");
                                    }else{
                                        flash("edit_stf","STUDENT EDIT Fail!","danger");
                                    }
								}
							?>
							<nav aria-label="breadcrumb">
								<ol class="breadcrumb">
									<li class="breadcrumb-item"><a href="index.php" class='text-decoration-none'>Home</a></li>
									<li class="breadcrumb-item"><a href="student_view.php" class='text-decoration-none'>View Students</a></li>
									<li class="breadcrumb-item active" aria-current="page">Edit Student</li>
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
														<label>STUDENT NAME</label>
														<div class='input-group-sm'>
															<input type='text' class='form-control text-primary' name='name' value='<?php echo $std["stdname"]; ?>' required>
														</div>
													</div>
													<div class='col-md-6 mt-3'>
														<label>STUDENT REGISTER NUMBER</label>
														<div class='input-group-sm'>
															<input type='text' class='form-control text-primary' name='reg' value='<?php echo $std["stdreg"]; ?>' required>
														</div>
													</div>
												</div>
												<div class='row'>
													<div class='col-md-6 mt-3'>
                                                        <label>STUDENT PASSWORD</label>
														<div class='input-group'>
															<input type='password' class='form-control text-primary' id='stfpass' name='pass' value='<?php echo $std["stdpass"]; ?>' required  aria-describedby="checkpass">
                                                            <button class="btn btn-sm btn-outline-secondary" type="button" id="checkpass">SHOW</button>
														</div>
													</div>
													<div class='col-md-6 mt-3'>
                                                        <label>STUDENT CLASS</label>
														<div class='input-group-sm'>
															<select class='form-control text-primary' name='cls' required>
                                                                <option value='' disabled>SELECT ONE</option>
                                                                <?php
																	$sql="select * from tbl_class";
																	$res=$con ->query($sql);
																	if($res->num_rows>0)
																	{
																		while($cls= $res->fetch_assoc())
																		{
																			if($cls["clsid"] == $std["stdcls"])
																			{
																				echo"
																					<option value='{$cls["clsid"]}' selected>{$cls["clsname"]}</option>
																				";
																			}
																			else
																			{
																				echo"
																					<option value='{$cls["clsid"]}'>{$cls["clsname"]}</option>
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
														<button type='submit' class='btn btn-success' name='submit' onclick="return confirm('Are You Sure ?')"><i class="fa fa-pencil" aria-hidden="true"></i> EDIT STUDENT</button>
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