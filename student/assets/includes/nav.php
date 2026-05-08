<?php 
	if(isset($_SESSION["stdid"]))
	{
		$sql="select * from tbl_department d inner join tbl_class c on c.depid=d.depid where d.depid='{$_SESSION["depid"]}' and c.clsid='{$_SESSION["clsid"]}'";
		$res=$con->query($sql);
		$row=$res->fetch_assoc();
		echo"
			<nav class='navbar navbar-expand-lg navbar-light bg-dark'>
				<div class='container-fluid'>
					<a class='navbar-brand text-light h1' href=''>STUDENT</a>
					<button class='navbar-toggler' type='button' data-bs-toggle='collapse' data-bs-target='#nav' aria-controls='nav' aria-expanded='false' aria-label='Toggle navigation'>
						<i class='fa fa-bars text-white'></i>
					</button>
					<div class='collapse navbar-collapse' id='nav'>
						<ul class='navbar-nav ms-auto mb-2 mb-lg-0'>
							<li class='nav-item'>
								<a class='nav-link text-light active' aria-current='page'>WELCOME - <span class='text-warning'>{$_SESSION["stdname"]} ({$row["depname"]} - {$row["clsname"]})</span></a>
							</li>
							<li class='nav-item'>
								<a class='nav-link text-light' href='index.php'><i class='fa fa-home' aria-hidden='true'></i> HOME</a>
							</li>
							<li class='nav-item'>
								<a class='nav-link text-danger'"; ?> onclick="return confirm('Are You Sure to Logout ?')" <?php echo" href='./logout.php'><i class='fa fa-sign-out' aria-hidden='true'></i> LOGOUT</a>
							</li>
						</ul>
					</div>
				</div>
			</nav>
		";
	}
	else
	{
		echo"
			<nav class='navbar navbar-expand-lg bg-dark'>
				<div class='container-fluid'>
					<a class='navbar-brand text-primary h1' href=''>STUDENT PANEL</a>
					<a class='nav-link text-light ms-auto' href='../index.php' data-aos='fade-down' data-aos-delay='250'><i class='fa fa-home' aria-hidden='true'></i> HOME</a>
				</div>
			</nav>
		";
	}
?>