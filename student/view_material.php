<?php
	include"./assets/includes/_config.php";
	include"./assets/includes/head.php";
	session_start();
	if(!isset($_SESSION["stdid"]))
	{
		header("location:login.php");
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
						<div class='col-md-3'>
							<div class='row'>
							<?php include "./assets/includes/sidebar.php"; ?>
							</div>
						</div>
						<div class='col-md-9 mt-3'>
							<nav aria-label="breadcrumb" data-aos="fade-down" data-aos-delay="50">
								<ol class="breadcrumb">
									<li class="breadcrumb-item"><a href="index.php" class='text-decoration-none'>Home</a></li>
									<li class="breadcrumb-item active" aria-current="page">View Materials</li>
								</ol>
							</nav>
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
                                                                    <th>SUBJECT</th>
                                                                    <th>STAFF NAME</th>
                                                                    <th class='text-center'>ACTION</th>
                                                                </tr>
                                                            </thead>
                                                            <tbody>
                                                                <?php
                                                                    $sql="select * from tbl_material mtl inner join tbl_subject subj on subj.subjid=mtl.subjid inner join tbl_staff stf on mtl.stfid=stf.stfid inner join tbl_department dep on dep.depid=stf.stfdep where mtl.clsid='{$_SESSION["clsid"]}'";
                                                                    $res=$con->query($sql);
                                                                    if($res->num_rows>0){
                                                                        $i=0;
                                                                        while($row = $res->fetch_assoc()){
                                                                            $i++;
																			echo"
																				<tr>
																					<td class='text-center'>{$i}</td>
																					<td class='text-left'>{$row["mtlname"]}</td>
																					<td class='text-left'>{$row["subjname"]}</td>
																					<td class='text-left'>{$row["stfname"]} ({$row["depname"]})</td>
																					<td class='text-center'><a href='./custom_pdf_viewer/pdfViewer.php?pdf_file={$row["mtl"]}' class='btn btn-outline-dark btn-sm' title='VIEW'><i class='fa fa-eye' aria-hidden='true'></i></a></td>
																				</tr>
																			";
                                                                        }
                                                                    }else{
                                                                        echo"
																				<tr>
																					<td colspan='5' class='text-center'><h6>NO MATERIAL FOUND</h6></td>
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
			</div>
		</div>
		<?php include "./assets/includes/foot.php"; ?>
	</body>
</html>