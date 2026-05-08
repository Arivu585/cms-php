<?php
	include "./assets/includes/_config.php";
	include "./assets/includes/head.php";
	session_start();
	if(!isset($_SESSION["stfid"]))
	{
		header("location:login.php");
	}
?>
<?php
	$sql="select * from tbl_assignment asg inner join tbl_subject subj on asg.subjid=subj.subjid inner join tbl_class cls on cls.clsid=asg.clsid inner join tbl_department dep on dep.depid=cls.depid where asg.asgid='{$_GET["id"]}' and asg.stfid='{$_SESSION["stfid"]}'";
	$res=$con->query($sql);
	$asgm=$res->fetch_assoc();
    if($asgm == null){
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
							<nav aria-label="breadcrumb" data-aos='fade-down' data-aos-delay='50'>
								<ol class="breadcrumb">
									<li class="breadcrumb-item"><a href="index.php" class='text-decoration-none'>Home</a></li>
									<li class="breadcrumb-item"><a href="assignment_view.php" class='text-decoration-none'>View Assignment</a></li>
									<li class="breadcrumb-item active" aria-current="page">View Uploaded Assignment</li>
								</ol>
							</nav>
							<div class='row mt-3'>
								<div class='col-md-12' data-aos='fade' data-aos-delay='250'>
									<h6>TITLE : <?php echo $asgm["title"]; ?></h6>
									<h6>SUBJECT : <?php echo $asgm["subjname"]; ?> (<?php echo $asgm["subjcode"];?>)</h6>
									<h6>CLASS : <?php echo $asgm["clsname"];?> (<?php echo $asgm["depname"];?>)</h6>
									<h6>DESCRIPTION : </h6>
									<p><?php echo $asgm["descp"]; ?></p>
									<hr>
									<h6>GIVEN DATE : <?php echo date_user_format($asgm["agdate"]); ?></h6>
									<h6>LAST DATE : <?php echo date_user_format($asgm["aedate"]); ?></h6>
									<hr>
								</div>
							</div>
							<div class='row'>
								<div class='col-md-12'>
									<div class='card' data-aos='fade-up' data-aos-delay='50'>
										<div class='card-body px-2 py-2'>
											<div class='container-fluid'>
												<div class='table-responsive'>
													<table class='table table-striped table-hover mt-2' id='myTable'>
														<thead class='bg-primary text-light text-center'>
															<tr>
																<th>SNO</th>
																<th>STUDENT NAME</th>
																<th>SUBMITED AT</th>
                                                                <th>ACTION</th>
															</tr>
														</thead>
														<tbody>
															<?php
																$sql="select * from tbl_assignment_submit asg inner join tbl_student std on asg.stdid=std.stdid where asg.asgid= '{$_GET["id"]}'";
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
																				<td class='text-left'>{$row["stdname"]}</td>
																				<td class='text-left'>{$row["date"]}</td>
																				<td class='text-center'><a href='../student/{$row["assignment"]}' class='btn btn-outline-dark btn-sm' onclick='downloadFile(\"{$row["assignment"]}\");' title='VIEW'><i class='fa fa-eye' aria-hidden='true'></i></a></td>
																				<input type='hidden' value='{$row["assignment"]}' id='file_name'>
																			</tr>
																		";
																	}
																}else{
																	echo"
																		<tr class='text-center'>
																			<td colspan='4'>NO ASSIGNMENT SUBMITED YET...</td>
																		</tr>
																	";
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
		<script>
			async function downloadFile(path){
			  await fetch(path, { method: 'GET', })
				.then(response=>{
				  if(!response.ok){
				  throw new Error(response.statusText);
				  }
				  return response.blob();
				})
				.then(response=>{
				  var fileName = path.replace(/^.*[\\/]/, '');
				  const url = window.URL.createObjectURL(response);
				  const a = document.createElement('a');
				  a.style.display = 'none';
				  a.href = url;
				  a.download = fileName;
				  document.body.appendChild(a);
				  a.click();
				  window.URL.revokeObjectURL(url);
				})
				.catch(error =>{
				  console.error('Error downloading file:', error)
				});
			}
		</script>
	</body>
</html>