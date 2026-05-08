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
							<nav aria-label="breadcrumb" data-aos="fade-down" data-aos-delay="50">
								<ol class="breadcrumb">
									<li class="breadcrumb-item"><a href="index.php" class='text-decoration-none'>Home</a></li>
									<li class="breadcrumb-item active" aria-current="page">View Staffs</li>
								</ol>
							</nav>
                            <?php flash('delete_stf');?>
                            <div class='row'>
                                <div class='col-md-12'>
                                    <div class='card bg-light'>
                                        <div class='card-body px-2 py-2'>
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
                                                                    <th>DEPARTMENT</th>
                                                                    <th colspan='2'>ACTION</th>
                                                                </tr>
                                                            </thead>
                                                            <tbody>
                                                                <?php
                                                                    $sql='select * from tbl_staff stf inner join tbl_department dep on stf.stfdep=dep.depid';
                                                                    $res=$con->query($sql);
                                                                    if($res->num_rows>0){
                                                                        $i=0;
                                                                        while($row = $res->fetch_assoc()){
                                                                            $i++;
																			echo"
																				<tr>
																					<td class='text-center'>{$i}</td>
																					<td class='text-left'>{$row["stfname"]}</td>
																					<td class='text-left'>{$row["stfreg"]}</td>
																					<td class='text-left'>{$row["depname"]}</td>
																					<td class='text-center'><a href='edit_staff.php?id={$row["stfid"]}' class='btn btn-outline-dark btn-sm' title='EDIT'><i class='fa fa-pencil' aria-hidden='true'></i></a></td>
																					<td class='text-center'><a href='delete_staff.php?id={$row["stfid"]}' class='btn btn-outline-danger btn-sm'";?> onclick="return confirm('Are You Sure to Delete ?')" <?php echo" title='DELETE'><i class='fa fa-trash' aria-hidden='true'></i></a></td>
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