<?php
	include "./assets/includes/_config.php";
	include "./assets/includes/head.php";
	session_start();
    header_remove(); 
	if(!isset($_SESSION["stdid"]))
	{
		header("location:login.php");
	}
?>
<?php
    $sql="select * from tbl_assignment asg inner join tbl_subject subj on asg.subjid=subj.subjid inner join tbl_staff stf on stf.stfid=asg.stfid inner join tbl_department dep on dep.depid=stf.stfdep where asg.asgid='{$_GET["id"]}' and asg.clsid ='{$_SESSION["clsid"]}' and asg.aedate > now()";
    $res=$con->query($sql);
    $asgm=$res->fetch_assoc();
    if(empty($asgm)){
        header("location:error.php");
    }
?>
<html>
	<head>
		<title>STUDENT</title>
	</head>
	<body>
        <header>
			<?php include "./assets/includes/nav.php"; ?>
		</header>
		<div class='container-fluid mb-5'>
			<div class='row'>
				<div class='col-md-12'>
					<div class='row'>
						<div class='col-md-3 col-sm-6'>
							<div class='row'>
								<?php include "./assets/includes/sidebar.php";?>
							</div>
						</div>
						<div class='col-md-9 mt-3'>
							<?php
								if(isset($_POST["submit"])){
									if(isset($_FILES["asg"])){
										$UploadFolder="./assignments/";
										$Filename=basename($_FILES["asg"]["name"]);
										$fileType=strtolower(pathinfo($_FILES["asg"]["name"],PATHINFO_EXTENSION));
										$UploadFile=$UploadFolder.md5($Filename.rand(10000,100000)).".".$fileType;
										if($fileType == 'pdf'){
											if(move_uploaded_file($_FILES["asg"]["tmp_name"],$UploadFile)){
												$sql="insert into tbl_assignment_submit (asgid,stdid,assignment,date) values ('{$_GET["id"]}','{$_SESSION["stdid"]}','{$UploadFile}',now())";
												if($con->query($sql))
												{
													flash("upl_asg","ASSIGNMENT UPLOADED","primary");
												}
												else{
													flash("upl_asg","ASSIGNMENT UPLOAD FAILED","danger");
												}
											}else{
                                                flash("upl_asg","ASSIGNMENT FOLDER NOT FOUND","danger");
                                            }	
										}else{
                                            flash("upl_asg","ASSIGNMENT FORMAT MUST BE PDF!","danger");
                                        }
									}
								}
							?>
							<nav aria-label="breadcrumb" data-aos='fade-down' data-aos-delay='50'>
								<ol class="breadcrumb">
									<li class="breadcrumb-item"><a href="index.php" class='text-decoration-none'>Home</a></li>
									<li class="breadcrumb-item"><a href="view_assignment.php" class='text-decoration-none'>View Assignment</a></li>
									<li class="breadcrumb-item active" aria-current="page">Upload Assignment</li>
								</ol>
							</nav>
							<?php flash('upl_asg'); ?>
							<form method='POST' action='' autocomplete='off' enctype="multipart/form-data">
								<div class='card bg-light' data-aos='fade-up' data-aos-delay='50'>
									<div class='card-body px-2 py-2'>
										<div class='row mt-3'>
											<div class='col-md-12' data-aos='fade' data-aos-delay='250'>
												<h6>TITLE : <?php echo $asgm["title"]; ?></h6>
												<h6>SUBJECT : <?php echo $asgm["subjname"]; ?> (<?php echo $asgm["subjcode"];?>)</h6>
												<h6>STAFF : <?php echo $asgm["stfname"];?> (<?php echo $asgm["depname"];?>)</h6>
												<h6>DESCRIPTION : </h6>
                                                <p><?php echo $asgm["descp"]; ?></p>
                                                <hr>
                                                <h6>GIVEN DATE : <?php echo date_user_format($asgm["agdate"]); ?></h6>
                                                <h6>LAST DATE : <?php echo date_user_format($asgm["aedate"]); ?></h6>
											</div>
										</div>
                                        <?php
                                             $sql1="select * from tbl_assignment_submit where stdid='{$_SESSION["stdid"]}' and asgid='{$_GET["id"]}'";
                                             $res1=$con->query($sql1);
                                             $asm=$res1->fetch_assoc();
                                        ?>
                                        <?php if(empty($asm)): ?>
                                            <hr>
                                            <div class='row mt-3'>
                                                <div class='col-md-12' data-aos='fade' data-aos-delay='1000'>
                                                    <div class='row'>
                                                        <div class='col-md-12'>
                                                            <div class='input-group-sm'>
                                                                <label>ASSIGNMENT FILE</label>
                                                                <input type='file' class='form-control text-primary' name='asg' required>
                                                            </div>
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>
                                            <div class='row mt-3' data-aos='fade' data-aos-delay='1250'>
                                                <div class='col-md-12'>
                                                    <input type='submit' id='file-upload' class='btn btn-success submit' name='submit' value='UPLOAD ASSIGNMENT'>
                                                </div>
                                            </div>
                                        <?php endif; ?>
									</div>
								</div>
							</form>
						</div>
					</div>
				</div>
			</div>
		</div>
		<?php include "./assets/includes/foot.php"; ?>
		<!-- <script>
			$(document).ready(function()
			{
				$('.select2').select2();
			});
		</script> -->
	</body>
</html>