<?php
	include "./assets/includes/_config.php";
	include "./assets/includes/head.php";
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
							<nav aria-label="breadcrumb" data-aos='fade-down' data-aos-delay='50'>
								<ol class="breadcrumb">
									<li class="breadcrumb-item"><a href="index.php" class='text-decoration-none'>Home</a></li>
									<li class="breadcrumb-item active" aria-current="page">View Material</li>
								</ol>
							</nav>
							<div class='row'>
								<div class='col-md-12'>
									<?php flash('delete_mtl'); ?>
									<div class='card' data-aos='fade-up' data-aos-delay='50'>
										<div class='card-body px-2 py-2'>
											<div class='container-fluid'>
												<div class='table-responsive'>
													<table class='table table-striped table-hover mt-2' id='myTable'>
														<thead class='bg-primary text-light'>
															<tr>
																<th class='text-center'>SNO</th>
																<th class='text-center'>MATERIAL NAME</th>
																<th class='text-center'>SUBJECT</th>
																<th class='text-center'>CLASS</th>
                                                                <th colspan='2' class='text-center'>ACTION</th>
															</tr>
														</thead>
														<tbody>
															<?php
																$sql="select * from tbl_material mtl inner join tbl_subject sub on mtl.subjid=sub.subjid inner join tbl_class c on mtl.clsid=c.clsid where mtl.stfid='{$_SESSION["stfid"]}'";
																$res=$con->query($sql);
																if($res->num_rows>0)
																{
																	$i=0;
																	while($row = $res->fetch_assoc())
																	{
																		$i++;
																		echo"
																			<tr>
																				<td class='text-center'>{$i}</td>
																				<td class='text-left'>{$row["mtlname"]}</td>
																				<td class='text-left'>{$row["subjname"]}</td>
																				<td class='text-left'>{$row["clsname"]}</td>
																				<td class='text-center'><a href='material_edit.php?id={$row["mtlid"]}' class='btn btn-outline-dark btn-sm' title='EDIT'><i class='fa fa-pencil' aria-hidden='true'></i></a></td>
																				<td class='text-center'><a href='material_delete.php?id={$row["mtlid"]}' class='btn btn-outline-danger btn-sm'";?> onclick="return confirm('Are You Sure to Delete ?')" <?php echo" title='DELETE'><i class='fa fa-trash' aria-hidden='true'></i></a></td>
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
		<?php include "./assets/includes/foot.php"; ?>
	</body>
</html>