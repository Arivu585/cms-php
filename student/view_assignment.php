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
									<li class="breadcrumb-item active" aria-current="page">View Assignments</li>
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
                                                                    <th>TITLE</th>
                                                                    <th>SUBJECT</th>
                                                                    <th>STAFF NAME</th>
                                                                    <th>LAST DATE</th>
                                                                    <th>ACTION</th>
                                                                </tr>
                                                            </thead>
                                                            <tbody>
                                                                <?php
                                                                    $d=strtotime("tomorrow");
                                                                    $tomorrow= date("Y-m-d");

                                                                    $sql="select * from tbl_assignment asg inner join tbl_subject subj on subj.subjid=asg.subjid inner join tbl_staff stf on asg.stfid=stf.stfid inner join tbl_department dep on dep.depid=stf.stfdep where asg.clsid='{$_SESSION["clsid"]}' and asg.aedate > now() " ;
                                                                    $res=$con->query($sql);
                                                                    if($res->num_rows>0){
                                                                        $i=0;
                                                                        while($row = $res->fetch_assoc()){
                                                                            $i++;
                                                                            $sql1="select * from tbl_assignment_submit where stdid='{$_SESSION["stdid"]}' and asgid='{$row["asgid"]}'";
                                                                            $res1=$con->query($sql1);
                                                                            $asm=$res1->fetch_assoc();
                                                                            if(empty($asm)){
                                                                                echo"
                                                                                    <tr>
                                                                                        <td class='text-center'>{$i}</td>
                                                                                        <td class='text-left'>{$row["title"]}</td>
                                                                                        <td class='text-left'>{$row["subjname"]}</td>
                                                                                        <td class='text-left'>{$row["stfname"]} ({$row["depname"]})</td>
                                                                                        <td class='text-left'>"; echo date_user_format($row["aedate"]); echo"</td>
                                                                                        <td class='text-center'><a href='upload_assignment.php?id={$row["asgid"]}' class='btn btn-outline-dark btn-sm' title='UPLOAD'><i class='fa fa-upload' aria-hidden='true'></i></a></td>
                                                                                    </tr>
                                                                                ";
                                                                            }else{
                                                                                echo"
                                                                                    <tr>
                                                                                        <td class='text-center'>{$i}</td>
                                                                                        <td class='text-left'>{$row["title"]}</td>
                                                                                        <td class='text-left'>{$row["subjname"]}</td>
                                                                                        <td class='text-left'>{$row["stfname"]} ({$row["depname"]})</td>
                                                                                        <td class='text-left'>"; echo date_user_format($row["aedate"]); echo"</td>
                                                                                        <td class='text-center'>SUBMITED AT {$asm["date"]}</td>
                                                                                    </tr>
                                                                                ";
                                                                            }
                                                                        }
                                                                    }else{
                                                                        echo"
																				<tr>
																					<td colspan='6' class='text-center'><h6>NO ASSIGNMENT FOUND</h6></td>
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