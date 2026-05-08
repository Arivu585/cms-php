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
									<li class="breadcrumb-item active" aria-current="page">Home</li>
								</ol>
							</nav>
							<div class='row'>
								<div class='col-md-4 mt-3'>
									<div class="card bg-light" style='height:200px;' data-aos="fade-up" data-aos-delay="100">
										<div class="card-body">
											<h3 class='text-center'><i class="fa fa-university" aria-hidden="true"></i> CLASS</h3>
											<?php 
												$sql="select * from tbl_class";
												$res=$con->query($sql);
												$cls=$res->fetch_all();
											?>
											<h1 class='text-center mt-4'><?php echo count($cls); ?></h1>
										</div>
										<div class="card-body text-center">
											<a href="view_class.php" class="card-link text-decoration-none">View Class</a>
										</div>
									</div>
								</div>
								<div class='col-md-4'>
									<div class="card bg-light mt-3" style='height:200px;' data-aos="fade-up" data-aos-delay="200">
										<div class="card-body">
											<h2 class='text-center'><i class="fa fa-book" aria-hidden="true"></i> ASSIGNMENT</h2>
											<?php 
												$sql="select * from tbl_assignment where stfid='{$_SESSION["stfid"]}'";
												$res=$con->query($sql);
												$sub=$res->fetch_all();
											?>
											<h1 class='text-center mt-4'><?php echo count($sub); ?></h1>
										</div>
										<div class="card-body text-center">
											<a href="view_assignment.php" class="card-link text-decoration-none">View Assignment</a>
										</div>
									</div>
								</div>
								<div class='col-md-4'>
									<div class="card bg-light mt-3" style='height:200px;' data-aos="fade-up" data-aos-delay="300">
										<div class="card-body">
											<h2 class='text-center'><i class="fa fa-book" aria-hidden="true"></i> MATERIAL</h2>
											<?php 
												$sql="select * from tbl_material where stfid='{$_SESSION["stfid"]}'";
												$res=$con->query($sql);
												$mtl=$res->fetch_all();
											?>
											<h1 class='text-center mt-4'><?php echo count($mtl); ?></h1>
										</div>
										<div class="card-body text-center">
											<a href="view_material.php" class="card-link text-decoration-none">View Material</a>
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