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
							<nav aria-label="breadcrumb" data-aos="fade-down" data-aos-delay="50">
								<ol class="breadcrumb">
									<li class="breadcrumb-item"><a href="index.php" class='text-decoration-none'>Home</a></li>
									<li class="breadcrumb-item active" aria-current="page">View Students</li>
								</ol>
							</nav>
                            <?php flash('delete_std');?>
                            <div class='row'>
                                <div class='col-md-12'>
                                    <div class='card bg-light'>
                                        <div class='card-body px-2 py-2'>
											<?php
												if(isset($_POST["submit"])){
													$cls=$_POST["cls"];
												}
											?>
											<form action="" method='POST'>
												<div class="row">
													<div class="col-md-6">
														<div class='row'>
															<div class='col-md-12 mt-3'>
																<div class='input-group-sm'>
																	<label>PICK A CLASS</label>
																	<select class='form-control text-primary' name='cls' required>
																		<option value="" disabled selected>SELECT ONE</option>
																		<?php
																			$sql="select * from tbl_class cls inner join tbl_department dep on cls.depid=dep.depid order by cls.clsname asc";
																			$res=$con->query($sql);
																			if($res->num_rows>0){
																				while($cls= $res->fetch_assoc()){
																					echo"
																						<option value='{$cls["clsid"]}'>{$cls["clsname"]} ({$cls["depname"]})</option>
																					";
																				}
																			}
																		?>
																	</select>
																</div>
															</div>
														</div>
														<div class='row mt-3'>
															<div class='col-md-12'>
																<button type='submit' class='btn btn-success' name='submit' ><i class="fa fa-eye" aria-hidden="true"></i> VIEW STUDENTS</button>
															</div>
														</div>
													</div>
												</div>
											</form>
											<?php if(isset($_POST["cls"])): ?>
											<hr>
											<div class="row">
												<?php
													$sql = "select * from tbl_class where clsid='{$_POST["cls"]}'";
													$res=$con->query($sql);
													$row=$res->fetch_assoc();
													echo"<h5>CLASS : {$row["clsname"]}</h5>";
												?>
											</div>
                                            <div class='row'>
                                                <div class='col-md-12 mt-3'>
                                                    <div class='container-fluid'>
												        <div class='table-responsive'>
                                                          <table class='table table-striped table-hover mt-2'>
                                                            <thead class='bg-primary text-center table-bordered'>
                                                                <tr>
                                                                    <th>S.No</th>
                                                                    <th>NAME</th>
                                                                    <th>REGISTER NUMBER</th>
                                                                    <th>CLASS & DEPARTMENT</th>
                                                                    <th colspan='2' class='text-center'>ACTION</th>
                                                                </tr>
                                                            </thead>
                                                            <tbody>
                                                                <?php
                                                                    $sql="select * from tbl_student std inner join tbl_class cls on std.stdcls=cls.clsid inner join tbl_department dep on cls.depid=dep.depid where cls.clsid='{$_POST["cls"]}' ";
                                                                    $res=$con->query($sql);
                                                                    if($res->num_rows>0){
                                                                        $i=0;
                                                                        while($row = $res->fetch_assoc()){
                                                                            $i++;
																			echo"
																				<tr>
																					<td class='text-center'>{$i}</td>
																					<td class='text-left'>{$row["stdname"]}</td>
																					<td class='text-left'>{$row["stdreg"]}</td>
																					<td class='text-left'>{$row["clsname"]} ({$row["depname"]})</td>
																					<td class='text-center'><a href='student_edit.php?id={$row["stdid"]}' class='btn btn-outline-dark btn-sm' title='EDIT'><i class='fa fa-pencil' aria-hidden='true'></i></a></td>
																					<td class='text-center'><a href='student_delete.php?id={$row["stdid"]}' class='btn btn-outline-danger btn-sm'";?> onclick="return confirm('Are You Sure to Delete ?')" <?php echo" title='DELETE'><i class='fa fa-trash' aria-hidden='true'></i></a></td>
																				</tr>
																			";
                                                                        }
                                                                    }
                                                                ?>
                                                            </tbody>
                                                          </table>
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>
											<?php endif; ?>
                                        </div>
                                    </div>
                                </div>
                            </div>
						</div>
					</div>
				</div>
			</div>
		</div>
		<?php include "./assets/includes/foot.php"; ?>
	</body>
</html>